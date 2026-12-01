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

const viaSemAnimacao = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const viaTemBootstrap = typeof bootstrap !== 'undefined'; // sem internet o CDN não carrega

// Modo escuro: troca o tema do Bootstrap e guarda a escolha
(function () {
    const raiz = document.documentElement;
    const botao = document.getElementById('botao-tema');

    function mostrar() {
        const escuro = raiz.getAttribute('data-bs-theme') === 'dark';
        botao.querySelector('.bi').className = 'bi bi-' + (escuro ? 'sun-fill' : 'moon-stars-fill');
        botao.setAttribute('aria-label', 'Mudar para o modo ' + (escuro ? 'claro' : 'escuro'));
    }

    botao.addEventListener('click', function () {
        const novo = raiz.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        raiz.setAttribute('data-bs-theme', novo);
        try {
            localStorage.setItem('tema', novo);
        } catch (erro) { /* sem localStorage a escolha vale só nesta página */ }
        mostrar();
    });

    mostrar();
})();

// Toasts (mensagens flash) e tooltips
if (viaTemBootstrap) {
    document.querySelectorAll('.toast').forEach(function (toast) {
        bootstrap.Toast.getOrCreateInstance(toast).show();
    });

    // Um tooltip só no body, para valer também nos elementos criados depois
    new bootstrap.Tooltip(document.body, { selector: '[data-bs-toggle="tooltip"]' });
    document.addEventListener('click', function (evento) {
        const alvo = evento.target.closest('[data-bs-toggle="tooltip"]');
        const tooltip = alvo && bootstrap.Tooltip.getInstance(alvo);
        if (tooltip) {
            tooltip.hide();
        }
    }, true);
}

// Modal de confirmação: data-confirm="mensagem" no formulário, no botão de envio ou no link
(function () {
    const janela = document.getElementById('modal-confirmar');
    let aoConfirmar = null;

    function perguntar(mensagem, acao) {
        if (!viaTemBootstrap) {
            if (window.confirm(mensagem)) {
                acao();
            }
            return;
        }
        aoConfirmar = acao;
        janela.querySelector('[data-mensagem]').textContent = mensagem;
        bootstrap.Modal.getOrCreateInstance(janela).show();
    }

    janela.querySelector('[data-confirmar]').addEventListener('click', function () {
        const acao = aoConfirmar;
        aoConfirmar = null;
        bootstrap.Modal.getInstance(janela).hide();
        if (acao) {
            acao();
        }
    });

    janela.addEventListener('shown.bs.modal', function () {
        janela.querySelector('[data-bs-dismiss]').focus();
    });

    document.addEventListener('submit', function (evento) {
        const form = evento.target;
        const botao = evento.submitter;
        const mensagem = (botao && botao.dataset.confirm) || form.dataset.confirm;

        if (!mensagem || form.dataset.confirmado) {
            return;
        }
        evento.preventDefault();
        perguntar(mensagem, function () {
            form.dataset.confirmado = '1';
            form.requestSubmit(botao || undefined);
            delete form.dataset.confirmado;
        });
    }, true);

    document.addEventListener('click', function (evento) {
        const link = evento.target.closest('a[data-confirm]');
        if (link) {
            evento.preventDefault();
            perguntar(link.dataset.confirm, function () {
                window.location.href = link.href;
            });
        }
    });
})();

// Spinner no botão enquanto o formulário é enviado (também evita o envio em dobro)
(function () {
    document.addEventListener('submit', function (evento) {
        const form = evento.target;
        const ehPost = (form.getAttribute('method') || '').toLowerCase() === 'post';
        const botao = evento.submitter || form.querySelector('button:not([type="button"])');

        if (evento.defaultPrevented || !botao || !(ehPost || 'loading' in form.dataset)) {
            return;
        }

        // Depois do envio, para o valor do botão ir junto no formulário
        setTimeout(function () {
            botao.dataset.original = botao.innerHTML;
            const icone = botao.querySelector('.bi');
            if (icone) {
                icone.remove();
            }
            botao.insertAdjacentHTML('afterbegin', '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span> ');
            botao.disabled = true;
        }, 0);
    });

    // Ao voltar no navegador, a página pode vir da memória com o botão travado
    window.addEventListener('pageshow', function (evento) {
        if (!evento.persisted) {
            return;
        }
        document.querySelectorAll('[data-original]').forEach(function (botao) {
            botao.innerHTML = botao.dataset.original;
            delete botao.dataset.original;
            botao.disabled = false;
        });
    });
})();

// Botão de voltar ao topo
(function () {
    const botao = document.getElementById('voltar-topo');

    function conferir() {
        botao.classList.toggle('visivel', window.scrollY > 300);
    }

    window.addEventListener('scroll', conferir, { passive: true });
    botao.addEventListener('click', function () {
        window.scrollTo({ top: 0, behavior: viaSemAnimacao ? 'auto' : 'smooth' });
        document.getElementById('conteudo').focus({ preventScroll: true });
    });
    conferir();
})();

// Elementos com a classe .revelar aparecem quando entram na tela
(function () {
    if (viaSemAnimacao || !('IntersectionObserver' in window)) {
        return;
    }

    const observador = new IntersectionObserver(function (itens) {
        itens.forEach(function (item) {
            if (item.isIntersecting) {
                item.target.classList.add('entrando', 'visivel');
                observador.unobserve(item.target);
                // Tira a transição depois, para não atrapalhar o hover do card
                setTimeout(function () {
                    item.target.classList.remove('entrando');
                }, 600);
            }
        });
    });

    document.documentElement.classList.add('tem-revelar');
    document.querySelectorAll('.revelar').forEach(function (elemento) {
        observador.observe(elemento);
    });
})();

// Botão de mostrar/ocultar a senha: data-mostrar-senha="id do campo"
document.querySelectorAll('[data-mostrar-senha]').forEach(function (botao) {
    const campo = document.getElementById(botao.dataset.mostrarSenha);

    botao.addEventListener('click', function () {
        const mostrar = campo.type === 'password';
        campo.type = mostrar ? 'text' : 'password';
        botao.querySelector('.bi').className = 'bi bi-' + (mostrar ? 'eye-slash' : 'eye');
        botao.setAttribute('aria-pressed', mostrar);
    });
});

// Medidor de força da senha: um ponto por tamanho e por variedade de caracteres
document.querySelectorAll('[data-forca-senha]').forEach(function (medidor) {
    const campo = document.getElementById(medidor.dataset.forcaSenha);
    const barra = medidor.querySelector('.progress-bar');
    const texto = medidor.querySelector('span');
    const niveis = [
        ['Senha fraca', 'bg-danger', 25],
        ['Senha razoável', 'bg-warning', 50],
        ['Senha boa', 'bg-info', 75],
        ['Senha forte', 'bg-success', 100]
    ];

    campo.addEventListener('input', function () {
        const senha = campo.value;
        const variedade = [/[a-z]/, /[A-Z]/, /\d/, /[^A-Za-z0-9]/].filter(function (regra) {
            return regra.test(senha);
        }).length;
        let nivel = 0;

        // Abaixo do mínimo de 8 caracteres é sempre fraca
        if (senha.length >= 8) {
            nivel = Math.min(3, Math.max(0, variedade - 1) + (senha.length >= 12 ? 1 : 0));
        }

        medidor.classList.toggle('d-none', senha === '');
        barra.className = 'progress-bar ' + niveis[nivel][1];
        barra.style.width = niveis[nivel][2] + '%';
        texto.textContent = niveis[nivel][0];
    });
});

// Selects com ícone ao lado: mostra o ícone da opção escolhida (option com data-icone)
(function () {
    function trocarIcone(select) {
        const grupo = select.closest('.input-group');
        const icone = grupo && grupo.querySelector('.input-group-text .bi');

        if (!icone || !select.querySelector('option[data-icone]')) {
            return;
        }
        icone.dataset.padrao = icone.dataset.padrao || icone.className;
        const opcao = select.selectedOptions[0];
        icone.className = opcao && opcao.dataset.icone ? 'bi bi-' + opcao.dataset.icone : icone.dataset.padrao;
    }

    // Um evento só no documento, para valer também nos selects criados depois
    document.addEventListener('change', function (evento) {
        if (evento.target.matches('select')) {
            trocarIcone(evento.target);
        }
    });
    window.addEventListener('pageshow', function () {
        document.querySelectorAll('select').forEach(trocarIcone);
    });
})();

// Prévia do aviso: acompanha o que é digitado no formulário
(function () {
    const previa = document.querySelector('[data-previa-aviso]');
    if (!previa) {
        return;
    }
    const titulo = document.getElementById('titulo');
    const mensagem = document.getElementById('mensagem');
    const tipo = document.getElementById('tipo');

    function atualizar() {
        previa.querySelector('[data-previa-titulo]').textContent = titulo.value.trim() || 'Título do aviso';
        previa.querySelector('[data-previa-mensagem]').textContent = mensagem.value.trim() || 'A mensagem aparece aqui.';
        previa.className = previa.className.replace(/alert-\w+/, 'alert-' + tipo.value);
        previa.querySelector('.bi').className = 'bi bi-' + tipo.selectedOptions[0].dataset.icone + ' fs-4 lh-1';
    }

    [titulo, mensagem, tipo].forEach(function (campo) {
        campo.addEventListener('input', atualizar);
    });
    window.addEventListener('pageshow', atualizar);
})();

// Prévia da cor e do nome do site nas configurações
(function () {
    const previa = document.getElementById('previa-cor');
    if (!previa) {
        return;
    }
    const cor = document.getElementById('cor_principal');
    const nome = document.getElementById('nome_site');

    function atualizar() {
        previa.style.setProperty('--cor-previa', cor.value);
        previa.querySelector('[data-previa-codigo]').textContent = cor.value;
        previa.querySelector('[data-previa-nome]').textContent = nome.value;
    }

    cor.addEventListener('input', atualizar);
    nome.addEventListener('input', atualizar);
    window.addEventListener('pageshow', atualizar);
})();

// Montador de formulários: o ícone do card acompanha o tipo do campo
(function () {
    function trocar(select) {
        const icone = select.closest('[data-campo]').querySelector('[data-icone-tipo]');
        icone.className = 'bi bi-' + select.selectedOptions[0].dataset.icone;
    }

    document.addEventListener('change', function (evento) {
        if (evento.target.matches('[data-campo] [data-tipo]')) {
            trocar(evento.target);
        }
    });
    window.addEventListener('pageshow', function () {
        document.querySelectorAll('[data-campo] [data-tipo]').forEach(trocar);
    });
})();
