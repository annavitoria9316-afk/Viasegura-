// Montador de formulários: adicionar, remover e reordenar os campos

(function () {
    const lista = document.getElementById('campos');
    const modelo = document.getElementById('modelo-campo');
    const botaoAdicionar = document.getElementById('adicionar-campo');
    const tiposComOpcoes = ['selecao', 'multipla'];

    // Número usado em campos[n]. Só aumenta, para nunca repetir depois de remover
    let proximo = lista.querySelectorAll('[data-campo]').length;

    // A caixa de opções só aparece em seleção e múltipla escolha
    function mostrarOpcoes(card) {
        const tipo = card.querySelector('[data-tipo]').value;
        card.querySelector('[data-opcoes]').classList.toggle('d-none', !tiposComOpcoes.includes(tipo));
    }

    // Refaz a numeração e desliga as setas que não têm para onde ir
    function atualizar() {
        const cards = lista.querySelectorAll('[data-campo]');

        cards.forEach(function (card, i) {
            card.querySelector('[data-numero]').textContent = i + 1;
            card.querySelector('[data-acao="subir"]').disabled = i === 0;
            card.querySelector('[data-acao="descer"]').disabled = i === cards.length - 1;
        });
    }

    botaoAdicionar.addEventListener('click', function () {
        // Copia o <template> trocando __N__ pelo número do campo
        lista.insertAdjacentHTML('beforeend', modelo.innerHTML.replaceAll('__N__', proximo));
        proximo++;
        atualizar();
        lista.lastElementChild.querySelector('input').focus();
    });

    // Um evento só na lista, para valer também nos campos criados depois
    lista.addEventListener('click', function (evento) {
        const botao = evento.target.closest('[data-acao]');
        if (!botao) {
            return;
        }
        const card = botao.closest('[data-campo]');

        if (botao.dataset.acao === 'remover') {
            card.remove();
        } else if (botao.dataset.acao === 'subir' && card.previousElementSibling) {
            card.previousElementSibling.before(card);
        } else if (botao.dataset.acao === 'descer' && card.nextElementSibling) {
            card.nextElementSibling.after(card);
        }

        atualizar();
    });

    lista.addEventListener('change', function (evento) {
        if (evento.target.matches('[data-tipo]')) {
            mostrarOpcoes(evento.target.closest('[data-campo]'));
        }
    });

    // Ao voltar no navegador, o tipo pode vir preenchido: confere as opções de novo
    window.addEventListener('pageshow', function () {
        lista.querySelectorAll('[data-campo]').forEach(mostrarOpcoes);
    });
    atualizar();
})();
