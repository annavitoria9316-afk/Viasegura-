// Scripts do Via Segura+

// Máscara de CPF: formata enquanto a pessoa digita (000.000.000-00)
document.querySelectorAll('[data-mask="cpf"]').forEach(function (campo) {
    campo.addEventListener('input', function () {
        campo.value = campo.value
            .replace(/\D/g, '')
            .slice(0, 11)
            .replace(/(\d{3})(\d)/, '$1.$2')
            .replace(/(\d{3})(\d)/, '$1.$2')
            .replace(/(\d{3})(\d{1,2})$/, '$1-$2');
    });
});
