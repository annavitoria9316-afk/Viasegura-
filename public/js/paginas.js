// Scripts das páginas de início, simulados, conteúdos e trilhas

// Números que contam de 0 até o valor quando aparecem na tela: data-contar="40"
(function () {
    const numeros = document.querySelectorAll('[data-contar]');

    if (!numeros.length || viaSemAnimacao || !('IntersectionObserver' in window)) {
        return; // o número final já vem escrito na página
    }

    function contar(elemento) {
        const total = Number(elemento.dataset.contar);
        const inicio = performance.now();

        requestAnimationFrame(function passo(agora) {
            const parte = Math.min(1, Math.max(0, (agora - inicio) / 1200));
            elemento.textContent = Math.round(total * (1 - Math.pow(1 - parte, 3)));
            if (parte < 1) {
                requestAnimationFrame(passo);
            }
        });
    }

    const observador = new IntersectionObserver(function (itens) {
        itens.forEach(function (item) {
            if (item.isIntersecting) {
                observador.unobserve(item.target);
                contar(item.target);
            }
        });
    });

    numeros.forEach(function (elemento) {
        observador.observe(elemento);
    });
})();
