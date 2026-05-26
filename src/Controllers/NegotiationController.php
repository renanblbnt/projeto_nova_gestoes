<?php

namespace App\Controllers;

use App\Services\CalculatorService;

class NegotiationController {

    // idealmente essa parte seria numa repositorie mas nao se aplica aqui
    private function findDebtById(int $debtId, array $dividas): ?array {
        foreach ($dividas as $divida) {
            if ($divida['id'] === $debtId) {
                return $divida;
            }
        }
        return null;
    }

    /**
     * renderiza a tela de simulação para uma divida especifica
     * @return void
     */
    public function showSimulation() {
        if (!isset($_SESSION['usuario'])) {
            header('Location: index.php?route=login');
            exit;
        }

        // garantindo que o id seja um numero inteiro
        $debtId = (int)($_GET['id'] ?? 0);
        $dividas = $_SESSION['usuario']['dividas'] ?? [];
        
        $dividaSelecionada = $this->findDebtById($debtId, $dividas);

        // redireciona caso tente acessar uma divida nao existente
        if (!$dividaSelecionada) {
            header('Location: index.php?route=dashboard');
            exit;
        }

        require_once __DIR__ . '/../Views/simulation.php';
    }

    /**
     * processa a confirmacao do acordo
     * @return void
     */
    public function confirm() {
        if (!isset($_SESSION['usuario'])) {
            header('Location: index.php?route=login');
            exit;
        }

        $debtId = (int)($_GET['id'] ?? 0);
        $installments = (int)($_POST['parcelas'] ?? 0);
        $dividas = $_SESSION['usuario']['dividas'] ?? [];
        
        $dividaSelecionada = $this->findDebtById($debtId, $dividas);

        if (!$dividaSelecionada) {
            header('Location: index.php?route=dashboard');
            exit;
        }

        // tenta realizar a simulação
        try {
            CalculatorService::simulate($dividaSelecionada['valor_original'], $installments);
            $mensagemSucesso = "Acordo confirmado com sucesso!";
        } catch (\InvalidArgumentException $e) {
            $erroValidacao = $e->getMessage();
        }

        require_once __DIR__ . '/../Views/simulation.php';
    }
}