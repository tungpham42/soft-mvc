<?php
namespace App\Controllers;

use Core\Controller;

class PostController extends Controller {
    
    // Example: Normal View
    public function index() {
        $this->view('posts/index', ['title' => 'Blog Posts']);
    }

    // Example: API Response for a React Frontend
    public function apiData() {
        $data = [
            'status' => 'success',
            'data' => ['price' => 1250, 'currency' => 'VND']
        ];
        return $this->json($data);
    }

    // Example: Redirect after an action
    public function store() {
        // Logic to save data...
        return $this->redirect('/post/index');
    }
}