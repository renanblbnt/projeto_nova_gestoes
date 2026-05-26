<?php

namespace App\Controllers;

class DebtController {
    
    /**
     * Renderiza o Dashboard com a listagem de dívidas do usuário
     * * @return void
     */
    public function index() {
        if (!isset($_SESSION['usuario'])) {
            header('Location: index.php?route=login');
            exit;
        }

        $usuario = $_SESSION['usuario'];
        
        if (!isset($usuario['dividas'])) {
            $usuario['dividas'] = [];
        }

        require_once __DIR__ . '/../Views/dashboard.php';
    }
}