<?php
namespace App\Controllers;

use Core\Controller;
use App\Models\User;

class UserController extends Controller {
    public function index() {
        $userModel = new User();
        $users = $userModel->getAllUsers();

        // Pass the database results to Smarty
        $this->view('user_list', [
            'title' => 'User Directory',
            'users' => $users
        ]);
    }
}