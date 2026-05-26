document.addEventListener('DOMContentLoaded', () => {
    const selectParcelas = document.getElementById('parcelas');
    const valorParcelaText = document.getElementById('valor-parcela');
    const valorTotalText = document.getElementById('valor-total');
    const labelParcelas = document.getElementById('label-parcelas');

    if (!selectParcelas || !valorParcelaText || !valorTotalText || !labelParcelas) return;

    const valorOriginal = parseFloat(selectParcelas.dataset.valorOriginal);

    function atualizarSimulacao() {
        const parcelas = parseInt(selectParcelas.value);
        let valorTotal = 0;
        let valorParcela = 0;

        if (parcelas === 1) {
            valorTotal = valorOriginal * 0.90;
            valorParcela = valorTotal;
            labelParcelas.innerText = 'Parcela única de:';
        } else {
            const taxaJuros = 0.015;
            valorTotal = valorOriginal * Math.pow(1 + taxaJuros, parcelas);
            valorParcela = valorTotal / parcelas;
            labelParcelas.innerText = `${parcelas}x de:`;
        }

        valorTotalText.innerText = valorTotal.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
        valorParcelaText.innerText = valorParcela.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
    }

    selectParcelas.addEventListener('change', atualizarSimulacao);
});