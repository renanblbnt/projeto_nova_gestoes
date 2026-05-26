<?php

namespace App\Controllers;

use App\Services\CalculatorService;

class NegotiationController {

    public function showSimulation() {
        if (!isset($_SESSION['usuario'])) {
            header('Location: index.php?route=login');
            exit;
        }

        $debtId = (int)($_GET['id'] ?? 0);
        $dividas = $_SESSION['usuario']['dividas'] ?? [];
        $dividaSelecionada = null;

        foreach ($dividas as $divida) {
            if ($divida['id'] === $debtId) {
                $dividaSelecionada = $divida;
                break;
            }
        }

        if (!$dividaSelecionada) {
            header('Location: index.php?route=dashboard');
            exit;
        }

        require_once __DIR__ . '/../Views/simulation.php';
    }

    public function confirm() {
        if (!isset($_SESSION['usuario'])) {
            header('Location: index.php?route=login');
            exit;
        }

        $debtId = (int)($_GET['id'] ?? 0);
        $installments = (int)($_POST['parcelas'] ?? 0);
        
        $dividas = $_SESSION['usuario']['dividas'] ?? [];
        $dividaSelecionada = null;

        foreach ($dividas as $divida) {
            if ($divida['id'] === $debtId) {
                $dividaSelecionada = $divida;
                break;
            }
        }

        if (!$dividaSelecionada) {
            header('Location: index.php?route=dashboard');
            exit;
        }

        try {
            CalculatorService::simulate($dividaSelecionada['valor_original'], $installments);

            $mensagemSucesso = "Acordo confirmado com sucesso!";
        } catch (\InvalidArgumentException $e) {
            $erroValidacao = $e->getMessage();
        }

        require_once __DIR__ . '/../Views/simulation.php';
    }
}