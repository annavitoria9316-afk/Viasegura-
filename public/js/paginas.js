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

// Simulado: progresso, bolinhas das questões e aviso de questões em branco
(function () {
    const form = document.getElementById('form-simulado');
    if (!form) {
        return;
    }
    const questoes = Array.from(form.querySelectorAll('.questao'));
    const bolinhas = form.querySelectorAll('.bolinha');
    const texto = form.querySelector('[data-respondidas]');
    const barra = form.querySelector('.progress');
    const janela = document.getElementById('modal-em-branco');
    const total = questoes.length;
    let enviarAssim = false;

    function respondida(questao) {
        return questao.querySelector('input:checked') !== null;
    }

    function atualizar() {
        const feitas = questoes.filter(respondida).length;

        texto.textContent = feitas + ' de ' + total + ' respondidas';
        barra.setAttribute('aria-valuenow', feitas);
        barra.firstElementChild.style.width = (feitas * 100 / total) + '%';
        questoes.forEach(function (questao, i) {
            const ok = respondida(questao);
            bolinhas[i].classList.toggle('respondida', ok);
            bolinhas[i].setAttribute('aria-label', 'Questão ' + (i + 1) + (ok ? ', respondida' : ', em branco'));
        });
    }

    function irPara(questao) {
        questao.scrollIntoView({ behavior: viaSemAnimacao ? 'auto' : 'smooth' });
        questao.focus({ preventScroll: true });
    }

    bolinhas.forEach(function (bolinha, i) {
        bolinha.addEventListener('click', function (evento) {
            evento.preventDefault();
            irPara(questoes[i]);
        });
    });

    form.addEventListener('submit', function (evento) {
        const brancas = questoes.filter(function (questao) {
            return !respondida(questao);
        }).length;

        if (!brancas || enviarAssim) {
            return;
        }
        const mensagem = brancas === 1
            ? 'Há 1 questão em branco. Ela conta como erro.'
            : 'Há ' + brancas + ' questões em branco. Elas contam como erro.';

        if (!viaTemBootstrap) {
            if (!window.confirm(mensagem + ' Enviar mesmo assim?')) {
                evento.preventDefault();
            }
            return;
        }
        evento.preventDefault();
        janela.querySelector('[data-mensagem]').textContent = mensagem;
        bootstrap.Modal.getOrCreateInstance(janela).show();
    });

    if (viaTemBootstrap) {
        janela.addEventListener('shown.bs.modal', function () {
            janela.querySelector('[data-bs-dismiss]').focus();
        });

        // "Revisar" leva para a primeira questão em branco
        janela.addEventListener('hidden.bs.modal', function () {
            const primeira = questoes.find(function (questao) {
                return !respondida(questao);
            });
            if (primeira && !enviarAssim) {
                irPara(primeira);
            }
        });
    }

    janela.querySelector('[data-enviar]').addEventListener('click', function () {
        enviarAssim = true;
        bootstrap.Modal.getInstance(janela).hide();
        form.requestSubmit();
    });

    form.addEventListener('change', atualizar);
    window.addEventListener('pageshow', function () {
        enviarAssim = false; // ao voltar no navegador, o aviso vale de novo
        atualizar();
    });
    atualizar();
})();

// Miniatura que não carregou (sem internet, por exemplo): fica só o ícone do conteúdo
document.querySelectorAll('.capa-conteudo img').forEach(function (imagem) {
    imagem.addEventListener('error', function () {
        imagem.parentElement.querySelector('.botao-play').remove();
        imagem.remove();
    });
});

// Barra de progresso de leitura da página do conteúdo
(function () {
    const barra = document.getElementById('barra-leitura');
    const artigo = document.getElementById('artigo');
    if (!barra || !artigo) {
        return;
    }

    function atualizar() {
        // Vai de 0 (topo da página) até 1 (fim do artigo visível na tela)
        const fim = artigo.getBoundingClientRect().bottom + window.scrollY - window.innerHeight;
        const parte = fim > 0 ? Math.min(1, window.scrollY / fim) : 1;
        barra.firstElementChild.style.transform = 'scaleX(' + parte + ')';
    }

    window.addEventListener('scroll', atualizar, { passive: true });
    window.addEventListener('resize', atualizar);
    atualizar();
})();
