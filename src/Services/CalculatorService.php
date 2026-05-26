<?php

namespace App\Services;

class CalculatorService {

    /**
     * processa a simulação aplicando descontos ou juros
     * @return array
     * @throws \InvalidArgumentException
     */

    public static function simulate(float $originalValue, int $installments): array {
        // idealmente essas opções viriam de uma tabela de alguma base contendo essas regras.
        // para o desafio deixei hardcoded com base nas regras do PDF.
        $allowedInstallments = [1, 2, 3, 6, 12];
        if (!in_array($installments, $allowedInstallments)) {
            throw new \InvalidArgumentException("Número de parcelas inválido para negociação.");
        }

        if ($installments === 1) {
            // regra a vista
            $totalValue = $originalValue * 0.90;
            $installmentValue = $totalValue;
        } else {
            // regra parcelado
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