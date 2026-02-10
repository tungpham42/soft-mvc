<?php
namespace App\Controllers;

use Core\Controller;

class HomeController extends Controller {
    public function index() {
        $data = [
            'title' => 'Welcome to My Framework',
            'content' => 'This is powered by PHP and Smarty!'
        ];
        $this->view('home', $data);
    }
}