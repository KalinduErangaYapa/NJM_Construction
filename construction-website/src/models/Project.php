<?php

namespace App\Models;

use App\Core\Model;

class Project extends Model {
    public function __construct() {
        parent::__construct();
        $this->ensureProjectImagesTable();
    }

    private function ensureProjectImagesTable(): void {
        // Safe to run on every request (IF NOT EXISTS).
        $this->db->exec(
            "CREATE TABLE IF NOT EXISTS project_images (
                id INT AUTO_INCREMENT PRIMARY KEY,
                project_id INT NOT NULL,
                image_path VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
            )"
        );
    }

    public function getAll() {
        // Keep `projects.image_path` as the "primary" image for backwards compatibility,
        // but prefer the first image from `project_images` when available.
        $stmt = $this->db->query(
            "SELECT p.*,
                    COALESCE(
                        (SELECT pi.image_path
                         FROM project_images pi
                         WHERE pi.project_id = p.id
                         ORDER BY pi.id ASC
                         LIMIT 1),
                        p.image_path
                    ) AS image_path
             FROM projects p
             ORDER BY p.created_at DESC"
        );
        return $stmt->fetchAll();
    }

    public function getById($id) {
        $stmt = $this->db->prepare("SELECT * FROM projects WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $project = $stmt->fetch();
        if (!$project) return $project;

        // Load images (and auto-migrate legacy `image_path` into project_images once).
        $images = $this->getImages($id);
        if (empty($images) && !empty($project['image_path'])) {
            $this->addImage($id, (string)$project['image_path']);
            $images = $this->getImages($id);
        }
        $project['images'] = $images;

        // Ensure primary image matches first image (if any)
        if (!empty($images) && ($project['image_path'] ?? '') !== $images[0]['image_path']) {
            $this->update($id, [
                'title' => $project['title'],
                'description' => $project['description'],
                'image_path' => $images[0]['image_path'],
            ]);
            $project['image_path'] = $images[0]['image_path'];
        }

        return $project;
    }

    public function countAll(): int {
        $stmt = $this->db->query("SELECT COUNT(*) FROM projects");
        return (int)$stmt->fetchColumn();
    }

    public function create($data) {
        $imagePaths = $data['image_paths'] ?? null;
        $primary = '';
        if (is_array($imagePaths) && !empty($imagePaths)) {
            $primary = (string)$imagePaths[0];
        } else {
            $primary = (string)($data['image_path'] ?? '');
        }

        $stmt = $this->db->prepare("INSERT INTO projects (title, description, image_path) VALUES (:title, :description, :image_path)");
        $stmt->execute([
            'title' => $data['title'],
            'description' => $data['description'],
            'image_path' => $primary,
        ]);

        $projectId = (int)$this->db->lastInsertId();

        if (is_array($imagePaths) && !empty($imagePaths)) {
            foreach ($imagePaths as $p) {
                $p = (string)$p;
                if ($p !== '') $this->addImage($projectId, $p);
            }
        } elseif ($primary !== '') {
            $this->addImage($projectId, $primary);
        }

        return $projectId;
    }

    public function delete($id) {
        // Delete image files (project_images + legacy fallback)
        $stmt = $this->db->prepare("SELECT image_path FROM projects WHERE id = :id");
        $stmt->execute(['id' => $id]);
        $project = $stmt->fetch();

        $paths = [];
        foreach ($this->getImages($id) as $img) {
            if (!empty($img['image_path'])) $paths[(string)$img['image_path']] = true;
        }
        if ($project && !empty($project['image_path'])) {
            $paths[(string)$project['image_path']] = true;
        }

        foreach (array_keys($paths) as $p) {
            $filePath = __DIR__ . '/../../public' . $p;
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }

        $stmt = $this->db->prepare("DELETE FROM projects WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }

    public function update($id, array $data) {
        $fields = [
            'title' => $data['title'],
            'description' => $data['description'],
        ];

        $sql = "UPDATE projects SET title = :title, description = :description";
        if (array_key_exists('image_path', $data)) {
            $sql .= ", image_path = :image_path";
            $fields['image_path'] = $data['image_path'];
        }
        $sql .= " WHERE id = :id";
        $fields['id'] = $id;

        $stmt = $this->db->prepare($sql);
        return $stmt->execute($fields);
    }

    public function addImage($projectId, string $imagePath) {
        $stmt = $this->db->prepare("INSERT INTO project_images (project_id, image_path) VALUES (:project_id, :image_path)");
        return $stmt->execute([
            'project_id' => $projectId,
            'image_path' => $imagePath,
        ]);
    }

    public function getImages($projectId): array {
        $stmt = $this->db->prepare("SELECT id, image_path FROM project_images WHERE project_id = :id ORDER BY id ASC");
        $stmt->execute(['id' => $projectId]);
        $rows = $stmt->fetchAll();
        return is_array($rows) ? $rows : [];
    }

    public function deleteImageById($projectId, $imageId) {
        $stmt = $this->db->prepare("DELETE FROM project_images WHERE id = :id AND project_id = :project_id");
        return $stmt->execute([
            'id' => $imageId,
            'project_id' => $projectId,
        ]);
    }
}
