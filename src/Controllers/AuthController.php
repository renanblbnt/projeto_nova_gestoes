<?php

namespace App\Controllers;

class AuthController {
    
    /**
     * Renderiza a tela de login
     * * @return void
     */
    public function showLogin() {
        if (isset($_SESSION['usuario'])) {
            //Se já estiver logado redireciona para evitar reautenticação
            header('Location: index.php?route=dashboard');
            exit;
        }
        require_once __DIR__ . '/../Views/login.php';
    }
    /**
     * Tentativa de login
     * @return void
     */
    public function login() {
        // garantindo que apenas numeros passem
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
    /**
     * encerra a sessão do usuario
     * @return void
     */
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        // limpa as variaveis da sessao na memoria
        $_SESSION = [];
        
        // limpa os cookie de sessao no navegador
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        
        // finaliza a sessao
        session_destroy();
        
        header('Location: index.php?route=login');
        exit;
    }
}