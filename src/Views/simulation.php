<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal de Autonegociação - Simulação</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex flex-col min-h-screen">

    <header class="bg-white shadow-sm">
        <div class="max-w-5xl mx-auto px-4 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold text-gray-800">Nova Gestões | Portal de Acordos</h1>
            <div class="flex items-center space-x-4">
                <span class="text-sm text-gray-600">Olá, <strong><?= htmlspecialchars($_SESSION['usuario']['nome']); ?></strong></span>
                <a href="index.php?route=logout" class="text-sm text-red-600 hover:underline">Sair do sistema</a>
            </div>
        </div>
    </header>

    <main class="flex-grow max-w-3xl mx-auto w-full px-4 py-8">
        
        <div class="mb-6">
            <a href="index.php?route=dashboard" class="text-blue-600 hover:underline flex items-center text-sm font-medium">
                &larr; Voltar para as minhas dívidas
            </a>
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-2xl font-bold text-gray-800 mb-6 border-b pb-4">Simulação de Acordo</h2>

            <?php if (isset($erroValidacao)): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6 text-sm">
                    <?= $erroValidacao; ?>
                </div>
            <?php endif; ?>

            <?php if (isset($mensagemSucesso)): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-4 rounded mb-6 text-sm flex flex-col space-y-2">
                    <span class="font-bold text-base">🎉 <?= $mensagemSucesso; ?></span>
                    <p class="text-gray-600">Parabéns por dar esse passo! O comprovante da sua autonegociação foi registrado no sistema e as instruções foram geradas.</p>
                </div>
            <?php endif; ?>

            <div class="bg-gray-50 rounded-md p-4 mb-6 border border-gray-200">
                <h3 class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-2">Contrato Selecionado</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-gray-600">Descrição do Débito:</p>
                        <p class="font-semibold text-gray-900"><?= htmlspecialchars($dividaSelecionada['descricao']); ?></p>
                    </div>
                    <div>
                        <p class="text-gray-600">Valor de Origem:</p>
                        <p class="font-semibold text-gray-900">R$ <?= number_format($dividaSelecionada['valor_original'], 2, ',', '.'); ?></p>
                    </div>
                </div>
            </div>

            <form action="index.php?route=simulation&id=<?= $dividaSelecionada['id']; ?>" method="POST" class="space-y-6" <?php if(isset($mensagemSucesso)) echo 'style="opacity: 0.6; pointer-events: none;"'; ?>>
                
                <div>
                    <label for="parcelas" class="block text-sm font-medium text-gray-700 mb-2">Escolha o plano de parcelamento:</label>
                    <select id="parcelas" name="parcelas" data-valor-original="<?= $dividaSelecionada['valor_original']; ?>" class="block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-gray-900 font-medium">
                        <option value="1">À vista (com 10% de desconto)</option>
                        <option value="2">2x (com juros de 1,5% a.m.)</option>
                        <option value="3">3x (com juros de 1,5% a.m.)</option>
                        <option value="6">6x (com juros de 1,5% a.m.)</option>
                        <option value="12">12x (com juros de 1,5% a.m.)</option>
                    </select>
                </div>

                <div class="bg-blue-50 border border-blue-200 rounded-md p-4 grid grid-cols-1 md:grid-cols-2 gap-4 text-center md:text-left">
                    <div>
                        <p id="label-parcelas" class="text-sm font-medium text-blue-700">Parcela única de:</p>
                        <p id="valor-parcela" class="text-2xl font-black text-blue-900">
                            R$ <?= number_format($dividaSelecionada['valor_original'] * 0.90, 2, ',', '.'); ?>
                        </p>
                    </div>
                    <div class="md:border-l md:border-blue-200 md:pl-6">
                        <p class="text-sm font-medium text-blue-700">Valor Total do Acordo:</p>
                        <p id="valor-total" class="text-2xl font-black text-blue-900">
                            R$ <?= number_format($dividaSelecionada['valor_original'] * 0.90, 2, ',', '.'); ?>
                        </p>
                    </div>
                </div>

                <?php if (!isset($mensagemSucesso)): ?>
                    <button type="submit" class="w-full bg-green-600 text-white py-3 px-4 rounded-md hover:bg-green-700 transition duration-200 font-bold text-center shadow shadow-green-200">
                        Confirmar Acordo e Gerar Boleto
                    </button>
                <?php else: ?>
                    <div class="text-center text-sm font-semibold text-green-700 bg-green-50 py-2 rounded border border-green-200">
                        ✓ Este contrato já foi renegociado com sucesso.
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </main>
    <script src="js/simulation.js"></script>
</body>
</html>