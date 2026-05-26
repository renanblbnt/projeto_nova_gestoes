<?php

require_once __DIR__ . '/../src/autoload.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// rota padrão login
$route = $_GET['route'] ?? 'login';

switch ($route) {
    case 'login':
        $controller = new App\Controllers\AuthController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->login();
        } else {
            $controller->showLogin();
        }
        break;

    case 'dashboard':
        $controller = new App\Controllers\DebtController();
        $controller->index();
        break;

    case 'simulation':
        $controller = new App\Controllers\NegotiationController();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->confirm();
        } else {
            $controller->showSimulation();
        }
        break;

    case 'logout':
        $controller = new App\Controllers\AuthController();
        $controller->logout();
        break;
    //rotas inexistentes ou manipuladas redirecionam para o login
    default:
        header('Location: index.php?route=login');
        exit;
}