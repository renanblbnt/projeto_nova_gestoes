<?php

namespace App\Controllers;

class AuthController {
    
    /**
     * Renderiza a tela de login
     * * @return void
     */
    public function showLogin() {
        if (isset($_SESSION['usuario'])) {
            header('Location: index.php?route=dashboard');
            exit;
        }
        require_once __DIR__ . '/../Views/login.php';
    }

    public function login() {
        $cpfInput = preg_replace('/[^0-9]/', '', $_POST['cpf'] ?? '');
        $dataNascInput = $_POST['data_nasc'] ?? '';

        $database = require __DIR__ . '/../database.php';
        $usuarioEncontrado = null;

        foreach ($database as $devedor) {
            if ($devedor['cpf'] === $cpfInput && $devedor['data_nasc'] === $dataNascInput) {
                $usuarioEncontrado = $devedor;
                break;
            }
        }

        if ($usuarioEncontrado) {
            //camada de segurança
            session_regenerate_id(true);
            $_SESSION['usuario'] = [
                'nome' => $usuarioEncontrado['nome'],
                'cpf' => $usuarioEncontrado['cpf'],
                'dividas' => $usuarioEncontrado['dividas']
            ];
            header('Location: index.php?route=dashboard');
            exit;
        } else {
            $erro = "Dados não conferem com nenhum devedor cadastrado.";
            require_once __DIR__ . '/../Views/login.php';
        }
    }

    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
        session_destroy();
        header('Location: index.php?route=login');
        exit;
    }
}