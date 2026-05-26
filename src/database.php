<?php

return [
    [
        'nome' => 'João Silva',
        'cpf' => '12345678900', 
        'data_nasc' => '1985-03-15', 
        'dividas' => [
            [
                'id' => 1,
                'descricao' => 'Financiamento Fiat Uno',
                'valor_original' => 3200.00,
                'data_vencimento' => '2025-10-10',
                'status' => 'Atrásado'
            ]
        ]
    ],
    [
        'nome' => 'Maria Souza',
        'cpf' => '98765432100',
        'data_nasc' => '1990-07-22',
        'dividas' => [
            [
                'id' => 2,
                'descricao' => 'Financiamento Honda Civic',
                'valor_original' => 8500.00,
                'data_vencimento' => '2025-08-15',
                'status' => 'Atrásado'
            ]
        ]
    ],
    [
        'nome' => 'Carlos Lima',
        'cpf' => '11122233300',
        'data_nasc' => '1978-01-01',
        'dividas' => [
            [
                'id' => 3,
                'descricao' => 'Financiamento VW Gol',
                'valor_original' => 1800.00,
                'data_vencimento' => '2025-05-20',
                'status' => 'Atrásado'
            ],
            [
                'id' => 4,
                'descricao' => 'Seguro',
                'valor_original' => 650.00,
                'data_vencimento' => '2025-06-12',
                'status' => 'Atrásado'
            ]
        ]
    ]
];