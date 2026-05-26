<?php

namespace App\Services;

class CalculatorService {
    public static function simulate(float $originalValue, int $installments): array {
        // Idealmente essas opções viriam de uma tabela de alguma base contendo essas regras.
        // Para o desafio deixei hardcoded com base nas regras do PDF.
        $allowedInstallments = [1, 2, 3, 6, 12];
        if (!in_array($installments, $allowedInstallments)) {
            throw new \InvalidArgumentException("Número de parcelas inválido para negociação.");
        }

        if ($installments === 1) {
            $totalValue = $originalValue * 0.90;
            $installmentValue = $totalValue;
        } else {
            $interestRate = 0.015;
            $totalValue = $originalValue * pow(1 + $interestRate, $installments);
            $installmentValue = $totalValue / $installments;
        }

        return [
            'installment_value' => round($installmentValue, 2),
            'total_value' => round($totalValue, 2)
        ];
    }
}