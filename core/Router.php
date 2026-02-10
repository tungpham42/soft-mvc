<?php
namespace Core;

class Router {
    public function run() {
        $url = $_GET['url'] ?? 'home/index';
        $url = explode('/', trim($url, '/'));

        $controllerName = 'App\\Controllers\\' . ucfirst($url[0]) . 'Controller';
        $method = $url[1] ?? 'index';

        if (class_exists($controllerName)) {
            $controller = new $controllerName();
            if (method_exists($controller, $method)) {
                call_user_func_array([$controller, $method], array_slice($url, 2));
            }
        }
    }
}