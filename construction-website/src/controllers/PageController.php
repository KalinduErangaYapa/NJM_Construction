<?php

namespace App\Controllers;

use App\Core\Controller;

class PageController extends Controller {
    public function home() {
        $this->view('pages/home');
    }

    public function contact() {
        $this->view('pages/contact');
    }
}
