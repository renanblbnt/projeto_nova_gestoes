document.addEventListener('DOMContentLoaded', () => {
    const cpfInput = document.getElementById('cpf');
    const dataNascInput = document.getElementById('data_nasc');
    const loginForm = document.getElementById('login-form');
    const errorDiv = document.getElementById('front-error');

    // previnir erros de script caso a pagina nao tenha esse form
    if (!cpfInput || !dataNascInput || !loginForm || !errorDiv) return;

    // validação cpf
    cpfInput.addEventListener('input', (e) => {
        let value = e.target.value.replace(/\D/g, ''); // Remove tudo que não é número
        
        if (value.length > 11) value = value.slice(0, 11);


        if (value.length > 9) {
            value = value.replace(/^(\d{3})(\d{3})(\d{3})(\d{1,2})$/, '$1.$2.$3-$4');
        } else if (value.length > 6) {
            value = value.replace(/^(\d{3})(\d{3})(\d{1,3})$/, '$1.$2.$3');
        } else if (value.length > 3) {
            value = value.replace(/^(\d{3})(\d{1,3})$/, '$1.$2');
        }

        e.target.value = value;
    });

    // Validações antes de enviar para o back, reduzindo requisições desnecessarioas 
    loginForm.addEventListener('submit', (e) => {
        const cpfLimpo = cpfInput.value.replace(/\D/g, '');
        let mensagensErro = [];

        // Resetar estilos de erro
        cpfInput.classList.remove('border-red-500');
        dataNascInput.classList.remove('border-red-500');
        errorDiv.classList.add('hidden');

        if (cpfLimpo.length !== 11) {
            mensagensErro.push('O CPF deve conter exatamente 11 dígitos.');
            cpfInput.classList.add('border-red-500');
        }

        if (!dataNascInput.value) {
            mensagensErro.push('A data de nascimento é obrigatória.');
            dataNascInput.classList.add('border-red-500');
        }

        if (mensagensErro.length > 0) {
            e.preventDefault(); 
            errorDiv.innerHTML = mensagensErro.join('<br>');
            errorDiv.classList.remove('hidden');
        }
    });
});