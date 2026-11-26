const whatsapp = "5564981678001";
const VALOR_BASE_JANTINHA = 22;
const VALOR_ESPETO_INCLUSO = 10;

// Estrutura já com IDs pensando na futura tabela "produtos" do PostgreSQL
const produtos = [
    { id: 1, nome: "Contra", preco: 10, categoria: "espetos" },
    { id: 2, nome: "Kafta", preco: 10, categoria: "espetos" },
    { id: 3, nome: "Frango com Bacon", preco: 10, categoria: "espetos" },
    { id: 4, nome: "Linguiça com Pimenta", preco: 10, categoria: "espetos" },
    { id: 5, nome: "Linguiça sem Pimenta", preco: 10, categoria: "espetos" },
    { id: 6, nome: "Coração", preco: 10, categoria: "espetos" },
    { id: 7, nome: "Queijo Provolone", preco: 10, categoria: "espetos" },
    { id: 8, nome: "Queijo Coalho", preco: 10, categoria: "espetos" },
    { id: 9, nome: "Cupim", preco: 10, categoria: "espetos" },
    { id: 10, nome: "Picanha", preco: 15, categoria: "espetos" },
    { id: 11, nome: "Peixe", preco: 12, categoria: "espetos" },
    { 
        id: 12, 
        nome: "Jantinha Completa", 
        preco: 22, 
        categoria: "jantinha",
        descricao: "Arroz, tropeiro, vinagrete, mandioca + 1 espeto de R$ 10 incluso."
    },
    { id: 13, nome: "Batata", preco: 20, categoria: "acompanhamentos" },
    { id: 14, nome: "Batata Especial", preco: 30, categoria: "acompanhamentos" },
    { id: 15, nome: "Coca 2L", preco: 13, categoria: "bebidas" },
    { id: 16, nome: "Coca 1.5L", preco: 11, categoria: "bebidas" },
    { id: 17, nome: "Coca 600ml", preco: 8, categoria: "bebidas" }
];

let carrinho = [];
let espetoSelecionadoJantinha = null;

function formatarMoeda(valor) {
    return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}

function renderizar(produtosFiltrados = produtos) {
    const cardapio = document.getElementById("cardapio");
    cardapio.innerHTML = "";

    produtosFiltrados.forEach(produto => {
        const ehJantinha = produto.categoria === "jantinha";
        const textoBotao = ehJantinha ? "Escolher Espeto" : "+ Adicionar";
        const acaoBotao = ehJantinha 
            ? `abrirModalJantinha()` 
            : `adicionar(${produto.id}, '${produto.nome}', ${produto.preco})`;

        cardapio.innerHTML += `
            <div class="card">
                <div>
                    <h3>${produto.nome}</h3>
                    ${produto.descricao ? `<p class="card-detalhe">${produto.descricao}</p>` : ""}
                    <p class="preco">${formatarMoeda(produto.preco)}</p>
                </div>
                <button onclick="${acaoBotao}">
                    ${textoBotao}
                </button>
            </div>
        `;
    });
}

/* Lógica do Modal da Jantinha */
function abrirModalJantinha() {
    const espetos = produtos.filter(p => p.categoria === "espetos");
    const containerOpcoes = document.getElementById("opcoesEspetosJantinha");
    containerOpcoes.innerHTML = "";

    // Seleciona o primeiro espeto por padrão
    espetoSelecionadoJantinha = espetos[0];

    espetos.forEach((espeto, index) => {
        const diferenca = Math.max(0, espeto.preco - VALOR_ESPETO_INCLUSO);
        const badgeTexto = diferenca > 0 
            ? `<span class="badge-adicional">+ ${formatarMoeda(diferenca)}</span>`
            : `<span class="badge-incluso">Incluso</span>`;

        containerOpcoes.innerHTML += `
            <label class="opcao-espeto ${index === 0 ? 'selecionado' : ''}" onclick="selecionarEspetoModal(${espeto.id}, this)">
                <input type="radio" name="espetoJantinha" value="${espeto.id}" ${index === 0 ? 'checked' : ''}>
                <span>${espeto.nome}</span>
                ${badgeTexto}
            </label>
        `;
    });

    atualizarPrecoModalJantinha();
    document.getElementById("modalJantinha").style.display = "flex";
}

function selecionarEspetoModal(idEspeto, elementoLabel) {
    document.querySelectorAll(".opcao-espeto").forEach(el => el.classList.remove("selecionado"));
    elementoLabel.classList.add("selecionado");

    espetoSelecionadoJantinha = produtos.find(p => p.id === idEspeto);
    atualizarPrecoModalJantinha();
}

function atualizarPrecoModalJantinha() {
    if (!espetoSelecionadoJantinha) return;
    const diferenca = Math.max(0, espetoSelecionadoJantinha.preco - VALOR_ESPETO_INCLUSO);
    const totalJantinha = VALOR_BASE_JANTINHA + diferenca;
    document.getElementById("precoFinalJantinha").innerText = formatarMoeda(totalJantinha);
}

function confirmarJantinha() {
    if (!espetoSelecionadoJantinha) return;

    const diferenca = Math.max(0, espetoSelecionadoJantinha.preco - VALOR_ESPETO_INCLUSO);
    const precoFinal = VALOR_BASE_JANTINHA + diferenca;
    const nomeItem = `Jantinha (Espeto: ${espetoSelecionadoJantinha.nome})`;

    adicionar(12, nomeItem, precoFinal, espetoSelecionadoJantinha.id);
    fecharModalJantinha();
}

function fecharModalJantinha() {
    document.getElementById("modalJantinha").style.display = "none";
}

/* Carrinho */
function adicionar(produtoId, nome, preco, espetoId = null) {
    // Agrupa apenas se for o exato mesmo item (inclusive mesmo espeto na jantinha)
    const itemExistente = carrinho.find(item => item.nome === nome);

    if (itemExistente) {
        itemExistente.quantidade += 1;
    } else {
        carrinho.push({ 
            produto_id: produtoId, 
            espeto_id: espetoId, 
            nome, 
            preco, 
            quantidade: 1 
        });
    }

    atualizarCarrinho();
}

function alterarQuantidade(index, delta) {
    carrinho[index].quantidade += delta;

    if (carrinho[index].quantidade <= 0) {
        carrinho.splice(index, 1);
    }

    atualizarCarrinho();
}

function atualizarCarrinho() {
    const lista = document.getElementById("itensCarrinho");
    const barraFlutuante = document.getElementById("barraFlutuante");
    
    lista.innerHTML = "";
    let total = 0;
    let totalItens = 0;

    if (carrinho.length === 0) {
        lista.innerHTML = `<p class="vazio">Seu carrinho está vazio. Escolha itens acima!</p>`;
        barraFlutuante.style.display = "none";
    } else {
        carrinho.forEach((item, index) => {
            const subtotal = item.preco * item.quantidade;
            total += subtotal;
            totalItens += item.quantidade;

            lista.innerHTML += `
                <div class="itemCarrinho">
                    <div class="item-info">
                        <span>${item.quantidade}x ${item.nome}</span>
                        <small>${formatarMoeda(subtotal)}</small>
                    </div>
                    <div class="controles-qtd">
                        <button onclick="alterarQuantidade(${index}, -1)">-</button>
                        <span>${item.quantidade}</span>
                        <button onclick="alterarQuantidade(${index}, 1)">+</button>
                    </div>
                </div>
            `;
        });

        barraFlutuante.style.display = "flex";
        document.getElementById("qtdFlutuante").innerText = `${totalItens} ${totalItens === 1 ? 'item' : 'itens'}`;
        document.getElementById("totalFlutuante").innerText = formatarMoeda(total);
    }

    document.getElementById("total").innerText = formatarMoeda(total);
}

function filtrar(categoria, botaoClicado) {
    document.querySelectorAll(".filtros button").forEach(btn => btn.classList.remove("ativo"));
    if (botaoClicado) botaoClicado.classList.add("ativo");

    if (categoria === "todos") {
        renderizar();
        return;
    }

    renderizar(produtos.filter(p => p.categoria === categoria));
}

function alternarEntrega() {
    const tipo = document.querySelector('input[name="tipoEntrega"]:checked').value;
    const campoEndereco = document.getElementById("endereco");
    campoEndereco.style.display = tipo === "Retirada" ? "none" : "block";
}

function alternarTroco() {
    const pagamento = document.getElementById("pagamento").value;
    const campoTroco = document.getElementById("troco");
    campoTroco.style.display = pagamento === "Dinheiro" ? "block" : "none";
}

function enviarWhatsApp() {
    if (carrinho.length === 0) {
        alert("Adicione pelo menos um item ao pedido!");
        return;
    }

    const nome = document.getElementById("nome").value.trim();
    const telefone = document.getElementById("telefone").value.trim();
    const tipoEntrega = document.querySelector('input[name="tipoEntrega"]:checked').value;
    const endereco = document.getElementById("endereco").value.trim();
    const pagamento = document.getElementById("pagamento").value;
    const troco = document.getElementById("troco").value.trim();
    const obs = document.getElementById("obs").value.trim();

    if (!nome || !telefone) {
        alert("Por favor, preencha seu nome e telefone.");
        return;
    }

    if (tipoEntrega === "Entrega" && !endereco) {
        alert("Por favor, informe o endereço para entrega.");
        return;
    }

    let total = 0;
    carrinho.forEach(item => total += item.preco * item.quantidade);

    // Objeto pronto para enviar via fetch() para sua futura API com PostgreSQL
    const dadosPedido = {
        cliente_nome: nome,
        cliente_telefone: telefone,
        tipo_entrega: tipoEntrega,
        endereco: tipoEntrega === "Entrega" ? endereco : null,
        forma_pagamento: pagamento,
        troco_para: pagamento === "Dinheiro" ? troco : null,
        observacoes: obs || null,
        valor_total: total,
        itens: carrinho
    };
    console.log("Payload pronto para o banco:", dadosPedido);

    let mensagem = `🔥 *RECANTO DO GUERREIRO*\n\n`;
    mensagem += `👤 *Cliente:* ${nome}\n`;
    mensagem += `📞 *Telefone:* ${telefone}\n`;
    mensagem += `🛵 *Tipo:* ${tipoEntrega}\n`;
    
    if (tipoEntrega === "Entrega") {
        mensagem += `📍 *Endereço:* ${endereco}\n`;
    }

    mensagem += `💳 *Pagamento:* ${pagamento}`;
    if (pagamento === "Dinheiro" && troco) {
        mensagem += ` (Troco para ${troco})`;
    }

    mensagem += `\n\n📋 *ITENS DO PEDIDO:*\n`;

    carrinho.forEach(item => {
        const subtotal = item.preco * item.quantidade;
        mensagem += `• ${item.quantidade}x ${item.nome} - ${formatarMoeda(subtotal)}\n`;
    });

    if (obs) {
        mensagem += `\n📝 *Obs:* ${obs}\n`;
    }

    mensagem += `\n💰 *TOTAL: ${formatarMoeda(total)}*`;

    const url = `https://wa.me/${whatsapp}?text=${encodeURIComponent(mensagem)}`;
    window.open(url, "_blank");
}

// Máscara de telefone
document.getElementById('telefone').addEventListener('input', function (evento) {
    let valor = evento.target.value.replace(/\D/g, "");
    valor = valor.replace(/^(\d{2})(\d)/g, "($1) $2");
    valor = valor.replace(/(\d)(\d{4})$/, "$1-$2");
    evento.target.value = valor;
});

renderizar();