<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Service;
use App\Models\Project;
use App\Models\Quote;
use App\Models\User;

class AuthController extends Controller {
    public function loginForm() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/admin');
        }
        $this->view('auth/login');
    }

    public function login() {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->findByUsername($username);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['role'] = $user['role'];
            $this->redirect('/admin');
        } else {
            $this->view('auth/login', ['error' => 'Invalid credentials']);
        }
    }

    public function registerForm() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect('/admin');
        }
        $this->view('auth/register');
    }

    public function register() {
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        
        // Simple validation
        if (empty($username) || empty($password)) {
             $this->view('auth/register', ['error' => 'All fields are required']);
             return;
        }

        $userModel = new User();
        if ($userModel->findByUsername($username)) {
            $this->view('auth/register', ['error' => 'Username already exists']);
            return;
        }

        if ($userModel->create($username, $password)) {
             $this->view('auth/login', ['success' => 'Registration successful! Please login.']);
        } else {
             $this->view('auth/register', ['error' => 'Registration failed. Try again.']);
        }
    }

    public function logout() {
        session_destroy();
        $this->redirect('/login');
    }

    public function dashboard() {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/login');
        }
        $serviceModel = new Service();
        $projectModel = new Project();
        $quoteModel = new Quote();

        $this->view('admin/dashboard', [
            'serviceCount' => $serviceModel->countAll(),
            'projectCount' => $projectModel->countAll(),
            // "Pending Quotes" = pending quote requests from contact form
            'pendingQuoteCount' => $quoteModel->countPendingRequests(),
        ]);
    }
}
