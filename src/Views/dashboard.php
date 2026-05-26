<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal de Autonegociação - Minhas Dívidas</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-white shadow-sm border-b border-gray-200">
        <div class="max-w-5xl mx-auto px-4 py-4 flex justify-between items-center">
            <div>
                <span class="text-xs font-bold text-gray-400 block tracking-wider">NOVAGESTÕES</span>
                <span class="text-sm font-medium text-gray-700">Olá, <strong class="text-gray-900"><?= htmlspecialchars($usuario['nome']); ?></strong></span>
            </div>
            <a href="index.php?route=logout" 
               class="text-sm font-medium text-red-600 hover:text-red-800 transition duration-150">
                Sair do sistema
            </a>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-4 py-8">
        <h1 class="text-xl font-bold text-gray-800 mb-6">Suas Dívidas Ativas</h1>

        <div class="bg-white rounded-lg shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">Descrição</th>
                            <th class="px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">Valor Original</th>
                            <th class="px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">Vencimento</th>
                            <th class="px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-4 text-xs font-semibold text-gray-600 uppercase tracking-wider text-right">Ação</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <?php foreach ($usuario['dividas'] as $divida): ?>
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4 text-sm font-medium text-gray-900">
                                    <?= htmlspecialchars($divida['descricao']); ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    R$ <?= number_format($divida['valor_original'], 2, ',', '.'); ?>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-600">
                                    <?= date('d/m/Y', strtotime($divida['data_vencimento'])); ?>
                                </td>
                                <td class="px-6 py-4 text-sm">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                        <?= htmlspecialchars($divida['status']); ?>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-right">
                                    <a href="index.php?route=simulation&id=<?= $divida['id']; ?>" 
                                       class="inline-flex items-center bg-blue-600 text-white px-3 py-1.5 rounded text-xs font-medium hover:bg-blue-700 transition duration-150">
                                        Simular Acordo
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>