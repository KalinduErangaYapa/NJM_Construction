<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Service;

class ServiceController extends Controller {
    private $serviceModel;

    public function __construct() {
        $this->serviceModel = new Service();
    }

    // Public Page
    public function index() {
        $services = $this->serviceModel->getAll();
        $this->view('pages/services', ['services' => $services]);
    }

    // Admin List
    public function adminIndex() {
        // Auth check should be here or in Router middleware
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');
        
        $services = $this->serviceModel->getAll();
        $this->view('admin/services/index', ['services' => $services]);
    }

    public function store() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'title' => $_POST['title'],
                'description' => $_POST['description'],
                'icon' => $_POST['icon'] ?? 'fa-hammer'
            ];
            $this->serviceModel->create($data);
            $this->redirect('/admin/services');
        }
    }

    public function edit() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        $id = $_GET['id'] ?? null;
        if (!$id) $this->redirect('/admin/services');

        $service = $this->serviceModel->getById($id);
        if (!$service) die("Service not found");

        $this->view('admin/services/edit', ['service' => $service]);
    }

    public function update() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = $_POST['id'] ?? null;
            if (!$id) $this->redirect('/admin/services');

            $data = [
                'title' => $_POST['title'] ?? '',
                'description' => $_POST['description'] ?? '',
                'icon' => $_POST['icon'] ?? 'fa-hammer'
            ];
            $this->serviceModel->update($id, $data);
            $this->redirect('/admin/services');
        }

        $this->redirect('/admin/services');
    }

    public function delete() {
        if (!isset($_SESSION['user_id'])) $this->redirect('/login');
        
        $id = $_GET['id'] ?? null;
        if ($id) {
            $this->serviceModel->delete($id);
        }
        $this->redirect('/admin/services');
    }
}
