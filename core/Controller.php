<?php
namespace Core;

class Controller {
    protected $smarty;

    public function __construct() {
        $this->smarty = new \Smarty();
        $this->smarty->setTemplateDir(__DIR__ . '/../app/views/');
        $this->smarty->setCompileDir(__DIR__ . '/../views_c/');
        
        // Bonus: Pass the app name or URL to all Smarty templates automatically
        $this->smarty->assign('APP_URL', $_ENV['APP_URL'] ?? 'http://localhost');
    }

    // Render a Smarty Template
    public function view($template, $data = []) {
        foreach ($data as $key => $value) {
            $this->smarty->assign($key, $value);
        }
        $this->smarty->display($template . '.tpl');
    }

    // Return a JSON response (Perfect for your AI/API tools)
    public function json($data, $status = 200) {
        header('Content-Type: application/json');
        http_response_code($status);
        echo json_encode($data);
        exit;
    }

    // Simple redirection helper
    public function redirect($url) {
        header('Location: ' . $url);
        exit;
    }
}