<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Project;

class ProjectController extends Controller {
    private $projectModel;

    public function __construct() {
        $this->projectModel = new Project();
    }

    public function index() {
        $projects = $this->projectModel->getAll();
        $this->view('pages/portfolio', ['projects' => $projects]);
    }

    // Public: single project view (client view)
    public function publicView() {
        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('/portfolio');

        $project = $this->projectModel->getById($id);
        if (!$project) die("Project not found");

        $this->view('pages/project_view', ['project' => $project]);
    }

    public function adminIndex() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');
        
        $projects = $this->projectModel->getAll();
        $this->view('admin/projects/index', ['projects' => $projects]);
    }

    public function store() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $title = $_POST['title'];
            $description = $_POST['description'];
            $imagePaths = [];

            // controllers/ is a sibling of public/ in this project structure
            $uploadDir = __DIR__ . '/../public/uploads/';
            if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
                $_SESSION['flash_error'] = 'Upload directory is not writable. Please create src/public/uploads and ensure it is writable.';
                $this->redirect('/admin/projects');
            }
            if (!is_writable($uploadDir)) {
                $_SESSION['flash_error'] = 'Upload directory is not writable. Please ensure src/public/uploads is writable.';
                $this->redirect('/admin/projects');
            }

            // Handle multiple upload: images[] (preferred)
            if (!empty($_FILES['images']) && is_array($_FILES['images']['name'] ?? null)) {
                $names = $_FILES['images']['name'];
                $tmps = $_FILES['images']['tmp_name'];
                $errors = $_FILES['images']['error'];

                for ($i = 0; $i < count($names); $i++) {
                    if (($errors[$i] ?? 1) !== 0) continue;
                    $originalName = basename((string)$names[$i]);
                    $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $originalName);
                    $fileName = time() . '_' . $i . '_' . $safeName;
                    $targetPath = $uploadDir . $fileName;
                    if (move_uploaded_file($tmps[$i], $targetPath)) {
                        $imagePaths[] = '/uploads/' . $fileName;
                    }
                }
            }

            // Backwards-compatible: single file "image"
            if (empty($imagePaths) && isset($_FILES['image']) && ($_FILES['image']['error'] ?? 1) === 0) {
                $originalName = basename((string)$_FILES['image']['name']);
                $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $originalName);
                $fileName = time() . '_' . $safeName;
                $targetPath = $uploadDir . $fileName;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                    $imagePaths[] = '/uploads/' . $fileName;
                }
            }

            $this->projectModel->create([
                'title' => $title,
                'description' => $description,
                'image_paths' => $imagePaths,
                'image_path' => $imagePaths[0] ?? '',
            ]);
            
            $this->redirect('/admin/projects');
        }
    }

    public function edit() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('/admin/projects');

        $project = $this->projectModel->getById($id);
        if (!$project) die("Project not found");

        $this->view('admin/projects/edit', ['project' => $project]);
    }

    public function update() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            $this->redirect('/admin/projects');
        }

        $id = $_POST['id'] ?? null;
        if (!$id) $this->redirect('/admin/projects');

        $project = $this->projectModel->getById($id);
        if (!$project) die("Project not found");

        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';

        // Remove selected existing images
        $existingImages = $project['images'] ?? [];
        $byId = [];
        foreach ($existingImages as $img) {
            if (!empty($img['id'])) {
                $byId[(string)$img['id']] = (string)($img['image_path'] ?? '');
            }
        }
        $removeIds = $_POST['remove_images'] ?? [];
        if (is_array($removeIds)) {
            foreach ($removeIds as $rid) {
                $rid = (string)$rid;
                if ($rid === '' || !isset($byId[$rid])) continue;
                $path = $byId[$rid];
                if ($path !== '' && str_starts_with($path, '/uploads/')) {
                    $filePath = __DIR__ . '/../public' . $path;
                    if (file_exists($filePath)) {
                        @unlink($filePath);
                    }
                }
                $this->projectModel->deleteImageById($id, $rid);
            }
        }

        // Upload new images (multiple)
        $uploadDir = __DIR__ . '/../public/uploads/';
        if (!is_dir($uploadDir) && !@mkdir($uploadDir, 0775, true) && !is_dir($uploadDir)) {
            $_SESSION['flash_error'] = 'Upload directory is not writable. Please create src/public/uploads and ensure it is writable.';
            $this->redirect('/admin/projects/edit?id=' . urlencode((string)$id));
        }
        if (!is_writable($uploadDir)) {
            $_SESSION['flash_error'] = 'Upload directory is not writable. Please ensure src/public/uploads is writable.';
            $this->redirect('/admin/projects/edit?id=' . urlencode((string)$id));
        }

        if (!empty($_FILES['images']) && is_array($_FILES['images']['name'] ?? null)) {
            $names = $_FILES['images']['name'];
            $tmps = $_FILES['images']['tmp_name'];
            $errors = $_FILES['images']['error'];

            for ($i = 0; $i < count($names); $i++) {
                if (($errors[$i] ?? 1) !== 0) continue;
                $originalName = basename((string)$names[$i]);
                $safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', $originalName);
                $fileName = time() . '_' . $i . '_' . $safeName;
                $targetPath = $uploadDir . $fileName;
                if (move_uploaded_file($tmps[$i], $targetPath)) {
                    $this->projectModel->addImage($id, '/uploads/' . $fileName);
                }
            }
        }

        // Recompute primary image (first image in table, else empty)
        $imgs = $this->projectModel->getImages($id);
        $primary = !empty($imgs) ? (string)$imgs[0]['image_path'] : '';

        $this->projectModel->update($id, [
            'title' => $title,
            'description' => $description,
            'image_path' => $primary,
        ]);
        $this->redirect('/admin/projects');
    }

    public function delete() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');
        
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->projectModel->delete($id);
        }
        $this->redirect('/admin/projects');
    }
}
