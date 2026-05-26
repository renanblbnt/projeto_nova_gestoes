<?php

namespace App\Controllers;

class DebtController {
    
    /**
     * renderiza o dashboard listando as dividas caso existam
     * * @return void
     */
    public function index() {
        // caso nao exista usuario evita que a area logada seja acessada
        if (!isset($_SESSION['usuario'])) {
            header('Location: index.php?route=login');
            exit;
        }

        $usuario = $_SESSION['usuario'];
        
        // evita estourar erro caso o ususario nao tenha dividas
        $usuario['dividas'] = $usuario['dividas'] ?? [];

        require_once __DIR__ . '/../Views/dashboard.php';
    }
}