<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Quiz Educacional - ESP32</title>

<style>
    body {
        font-family: Arial, sans-serif;
        background: #f4f4f4;
        padding: 20px;
        display: flex;
        justify-content: center;
    }

    #app {
        width: 900px;
    }

    .card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 0 18px rgba(0,0,0,0.15);
        transition: opacity 0.5s ease, transform 0.5s ease;
    }

    .hidden {
        opacity: 0;
        transform: translateY(25px);
        pointer-events: none;
    }

    h2, h3 {
        text-align: center;
    }

    .linhaNome {
        margin-bottom: 20px;
        text-align: center;
    }

    .linhaNome input {
        padding: 8px 10px;
        font-size: 16px;
        width: 260px;
        border-radius: 8px;
        border: 1px solid #ccc;
    }

    .categoriaBtn {
        background: #dfe8ff;
        margin: 10px;
        padding: 18px;
        font-size: 18px;
        border-radius: 10px;
        cursor: pointer;
        text-align: center;
        transition: 0.2s;
        box-shadow: 0 3px 8px rgba(0,0,0,0.15);
    }

    .categoriaBtn:hover {
        transform: scale(1.05);
        background: #c9d9ff;
    }

    #timer {
        width: 100%;
        height: 20px;
        background: #ddd;
        border-radius: 12px;
        overflow: hidden;
        margin-top: 20px;
        margin-bottom: 25px;
    }

    #timerBar {
        height: 100%;
        width: 100%;
        background: #6aa6ff;
        transition: width 0.2s linear;
    }

    #progresso {
        margin-top: 10px;
        margin-bottom: 35px;
        width: 100%;
        height: 18px;
        background: #ddd;
        border-radius: 12px;
        overflow: hidden;
    }

    #progBar {
        height: 100%;
        width: 0%;
        background: #70d47c;
        transition: width 0.5s ease;
    }

    #pergunta {
        font-size: 22px;
        font-weight: bold;
        margin-bottom: 15px;
    }

    .opcao {
        background: #e0e0e0;
        padding: 14px;
        margin: 10px 0;
        border-radius: 10px;
        cursor: pointer;
        font-size: 17px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.15);
        transition: 0.2s;
    }

    .opcao:hover {
        background: #d6d6d6;
        transform: scale(1.03);
    }

    .pressed { background: #b3d8ff !important; transform: scale(1.05);}
    .correto { background: #a6f3a6 !important; animation: brilhoVerde 0.5s ease;}
    .errado { background: #ffb3b3 !important; animation: brilhoVermelho 0.5s ease;}

    @keyframes brilhoVerde {
        from { box-shadow: 0 0 20px #5cff5c; }
        to { box-shadow: none; }
    }
    @keyframes brilhoVermelho {
        from { box-shadow: 0 0 20px #ff5c5c; }
        to { box-shadow: none; }
    }

    #status {
        margin-top: 20px;
        font-size: 18px;
        text-align: center;
        min-height: 30px;
    }

    #resultadoFinal {
        text-align: center;
        margin-top: 30px;
        font-size: 22px;
        font-weight: bold;
    }

    #btnReinicio {
        padding: 12px 25px;
        font-size: 18px;
        background: #6aa6ff;
        color: white;
        border: none;
        border-radius: 10px;
        cursor: pointer;
        margin-top: 25px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        transition: 0.2s;
    }

    #btnReinicio:hover {
        transform: scale(1.05);
        background: #5c92e6;
    }

    /* Ranking */

    #rankingArea {
        margin-top: 25px;
        border-top: 1px solid #ddd;
        padding-top: 20px;
    }

    #rankingArea h3 {
        margin-bottom: 10px;
    }

    #rankingFiltros {
        display: flex;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 10px;
        align-items: center;
        font-size: 14px;
    }

    #rankingFiltros label {
        margin-right: 4px;
    }

    #rankingFiltros select,
    #rankingFiltros input {
        padding: 6px 8px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 14px;
    }

    #rankingTabela {
        width: 100%;
        border-collapse: collapse;
        font-size: 14px;
    }

    #rankingTabela th,
    #rankingTabela td {
        border: 1px solid #ddd;
        padding: 6px 8px;
        text-align: left;
    }

    #rankingTabela th {
        background: #f0f0f0;
    }

</style>

</head>
<body>

<div id="app">

    <!-- TELA INICIAL -->
    <div id="telaCategorias" class="card">
        <h2>Quiz Educacional - Escolha a Categoria</h2>

        <div class="linhaNome">
            <label for="nomeJogadorInput">Digite seu nome: </label><br>
            <input id="nomeJogadorInput" type="text" placeholder="Seu nome">
            <div style="font-size:13px; color:#666; margin-top:5px;">
                O nome será usado no ranking.
            </div>
        </div>

        <div id="listaCategorias"></div>

        <div id="rankingArea">
            <h3>Ranking</h3>
            <div id="rankingFiltros">
                <div>
                    <label for="filtroCategoria">Categoria:</label>
                    <select id="filtroCategoria">
                        <option value="todas">Todas</option>
                    </select>
                </div>
                <div>
                    <label for="filtroNome">Nome:</label>
                    <input id="filtroNome" type="text" placeholder="Filtrar por nome">
                </div>
            </div>
            <table id="rankingTabela">
                <thead>
                    <tr>
                        <th>Nome</th>
                        <th>Categoria</th>
                        <th>Pontuação</th>
                        <th>Data/Hora</th>
                    </tr>
                </thead>
                <tbody id="rankingBody">
                </tbody>
            </table>
        </div>
    </div>

    <!-- TELA DO QUIZ -->
    <div id="telaQuiz" class="card hidden">
        <h3 id="nomeCategoria"></h3>

        <div id="timer"><div id="timerBar"></div></div>
        <div id="progresso"><div id="progBar"></div></div>

        <div id="pergunta"></div>
        <div id="opcoes"></div>

        <div id="status"></div>
        <div id="resultadoFinal"></div>
    </div>

</div>

<script>
// ------------------------------------------------------------------------
// CATEGORIAS E QUESTÕES (mais difíceis)
// ------------------------------------------------------------------------

const categorias = [
{
    nome: "Conhecimentos Gerais Avançados",
    questoes: [
        { pergunta:"Qual filósofo é conhecido pela frase 'Só sei que nada sei'?", op:["A) Aristóteles","B) Platão","C) Sócrates","D) Descartes"], correta:"C" },
        { pergunta:"Qual destes países NÃO faz parte do G7?", op:["A) Canadá","B) Japão","C) Rússia","D) Itália"], correta:"C" },
        { pergunta:"Em qual continente fica o Deserto do Saara?", op:["A) Ásia","B) África","C) Oceania","D) América"], correta:"B" },
        { pergunta:"Quem escreveu 'Dom Quixote'?", op:["A) Machado de Assis","B) Cervantes","C) Victor Hugo","D) Shakespeare"], correta:"B" },
        { pergunta:"A ONU foi criada após qual guerra?", op:["A) Primeira Guerra Mundial","B) Guerra Fria","C) Segunda Guerra Mundial","D) Guerra do Vietnã"], correta:"C" },
        { pergunta:"Qual é o idioma oficial mais falado na Suíça?", op:["A) Francês","B) Alemão","C) Italiano","D) Inglês"], correta:"B" },
        { pergunta:"Qual desses elementos é um gás nobre?", op:["A) Hélio","B) Oxigênio","C) Nitrogênio","D) Hidrogênio"], correta:"A" },
        { pergunta:"Quantos países compõem a União Europeia (aprox. 2024)?", op:["A) 19","B) 24","C) 27","D) 32"], correta:"C" },
        { pergunta:"Qual é a capital administrativa da África do Sul?", op:["A) Joanesburgo","B) Pretória","C) Cidade do Cabo","D) Durban"], correta:"B" },
        { pergunta:"Quem formulou a teoria da relatividade geral?", op:["A) Newton","B) Einstein","C) Planck","D) Bohr"], correta:"B" }
    ]
},
{
    nome: "História Avançada",
    questoes: [
        { pergunta:"A Revolução Russa que levou os bolcheviques ao poder ocorreu em:", op:["A) 1905","B) 1914","C) 1917","D) 1929"], correta:"C" },
        { pergunta:"O Tratado de Versalhes foi assinado ao final de qual guerra?", op:["A) Guerra Franco-Prussiana","B) Primeira Guerra Mundial","C) Segunda Guerra Mundial","D) Guerra dos Cem Anos"], correta:"B" },
        { pergunta:"Qual civilização antiga construiu Machu Picchu?", op:["A) Astecas","B) Incas","C) Maias","D) Olmecas"], correta:"B" },
        { pergunta:"A Guerra Fria teve como principais potências:", op:["A) EUA e Alemanha","B) URSS e China","C) EUA e URSS","D) França e Inglaterra"], correta:"C" },
        { pergunta:"A queda da Bastilha, marco da Revolução Francesa, ocorreu em:", op:["A) 1789","B) 1804","C) 1815","D) 1848"], correta:"A" },
        { pergunta:"Quem foi conhecido como 'O Libertador' em vários países da América do Sul?", op:["A) San Martín","B) Bolívar","C) Hidalgo","D) Toussaint"], correta:"B" },
        { pergunta:"A independência dos Estados Unidos foi reconhecida pelo Tratado de Paris em:", op:["A) 1776","B) 1783","C) 1812","D) 1865"], correta:"B" },
        { pergunta:"O período do 'Milagre Econômico' brasileiro ocorreu principalmente em qual ditadura?", op:["A) Estado Novo","B) Ditadura Militar pós-64","C) República Velha","D) Governo Collor"], correta:"B" },
        { pergunta:"Quem foi o primeiro imperador do Brasil?", op:["A) Dom Pedro I","B) Dom Pedro II","C) Dom João VI","D) Tiradentes"], correta:"A" },
        { pergunta:"A política de 'apartheid' ocorreu em:", op:["A) EUA","B) África do Sul","C) Índia","D) Austrália"], correta:"B" }
    ]
},
{
    nome: "Ciências da Natureza",
    questoes: [
        { pergunta:"Qual partícula subatômica possui carga negativa?", op:["A) Próton","B) Nêutron","C) Elétron","D) Pósitron"], correta:"C" },
        { pergunta:"Qual é a fórmula química da glicose?", op:["A) CO2","B) H2O","C) C6H12O6","D) C2H5OH"], correta:"C" },
        { pergunta:"Qual órgão é responsável pela filtragem do sangue e produção de urina?", op:["A) Fígado","B) Pâncreas","C) Rins","D) Baço"], correta:"C" },
        { pergunta:"A principal fonte de energia para quase todos os ecossistemas terrestres é:", op:["A) Energia nuclear","B) Energia solar","C) Energia eólica","D) Energia geotérmica"], correta:"B" },
        { pergunta:"Qual lei afirma que 'toda ação corresponde a uma reação de mesma intensidade e sentido oposto'?", op:["A) 1ª Lei de Newton","B) 2ª Lei de Newton","C) 3ª Lei de Newton","D) Lei da Gravitação Universal"], correta:"C" },
        { pergunta:"As bases nitrogenadas do DNA incluem:", op:["A) Adenina, Timina, Citosina, Guanina","B) Adenina, Uracila, Citosina, Guanina","C) Adenina, Timina, Uracila, Guanina","D) Adenina, Citosina, Guanina, Uracila"], correta:"A" },
        { pergunta:"O efeito estufa é causado principalmente pelo aumento de:", op:["A) Ozônio na estratosfera","B) CO2 e outros gases na atmosfera","C) Oxigênio na troposfera","D) Nitrogênio no solo"], correta:"B" },
        { pergunta:"Qual tipo de onda é usada principalmente na comunicação de telefonia celular?", op:["A) Ondas de rádio","B) Ondas sonoras","C) Ondas gravitacionais","D) Ondas de choque"], correta:"A" },
        { pergunta:"A unidade de medida oficial de energia no SI é:", op:["A) Watt","B) Joule","C) Caloria","D) Newton"], correta:"B" },
        { pergunta:"O fenômeno de 'refração' ocorre quando:", op:["A) A luz muda de meio e muda de velocidade","B) A luz é absorvida","C) A luz é totalmente refletida","D) A luz é bloqueada"], correta:"A" }
    ]
},
{
    nome: "Matemática e Lógica",
    questoes: [
        { pergunta:"A soma dos ângulos internos de um triângulo é:", op:["A) 90°","B) 180°","C) 270°","D) 360°"], correta:"B" },
        { pergunta:"Qual é o valor de x em: 2x + 5 = 17?", op:["A) 4","B) 5","C) 6","D) 7"], correta:"C" },
        { pergunta:"O logaritmo log10(1000) é:", op:["A) 1","B) 2","C) 3","D) 4"], correta:"C" },
        { pergunta:"Em probabilidade, o resultado de jogar um dado perfeito é um evento com:", op:["A) 4 resultados possíveis","B) 5 resultados possíveis","C) 6 resultados possíveis","D) 10 resultados possíveis"], correta:"C" },
        { pergunta:"Uma função f(x) = 2x + 3 é:", op:["A) Constante","B) Linear","C) Quadrática","D) Exponencial"], correta:"B" },
        { pergunta:"Se um conjunto A tem 5 elementos, o número de subconjuntos de A é:", op:["A) 5","B) 10","C) 16","D) 32"], correta:"D" },
        { pergunta:"A diagonal de um quadrado de lado 1 tem comprimento:", op:["A) 1","B) 2","C) √2","D) √3"], correta:"C" },
        { pergunta:"A média aritmética de 4, 8 e 12 é:", op:["A) 6","B) 8","C) 10","D) 12"], correta:"B" },
        { pergunta:"Qual dos números é primo?", op:["A) 21","B) 25","C) 29","D) 33"], correta:"C" },
        { pergunta:"Se a razão de uma PA é 3 e o primeiro termo é 2, o quarto termo é:", op:["A) 5","B) 8","C) 11","D) 14"], correta:"D" }
    ]
},
{
    nome: "Tecnologia e Computação",
    questoes: [
        { pergunta:"Qual é a função principal de um sistema operacional?", op:["A) Gerar relatórios","B) Gerenciar hardware e recursos","C) Editar imagens","D) Compilar códigos"], correta:"B" },
        { pergunta:"Na programação, um laço que nunca termina é chamado de:", op:["A) Loop finito","B) Função recursiva","C) Loop infinito","D) Ponteiro nulo"], correta:"C" },
        { pergunta:"Qual destes protocolos é usado para envio de e-mails?", op:["A) HTTP","B) SMTP","C) FTP","D) SSH"], correta:"B" },
        { pergunta:"Em banco de dados, SQL significa:", op:["A) Simple Query Language","B) Structured Query Language","C) Super Query Logic","D) System Query Language"], correta:"B" },
        { pergunta:"Qual destes NÃO é um sistema operacional?", op:["A) Linux","B) Windows","C) Android","D) HTML"], correta:"D" },
        { pergunta:"O que é código aberto (open source)?", op:["A) Código secreto","B) Código disponível para uso e modificação","C) Código pago e fechado","D) Código criptografado"], correta:"B" },
        { pergunta:"Na Web, CSS é usado para:", op:["A) Estruturar conteúdo","B) Estilizar páginas","C) Salvar dados","D) Proteger o servidor"], correta:"B" },
        { pergunta:"Qual é o nome do componente que processa instruções em um computador?", op:["A) RAM","B) HD","C) CPU","D) GPU"], correta:"C" },
        { pergunta:"Em redes, o endereço IP v4 possui quantos bits?", op:["A) 32","B) 64","C) 128","D) 16"], correta:"A" },
        { pergunta:"Git é uma ferramenta usada principalmente para:", op:["A) Modelagem 3D","B) Controle de versão de código","C) Criação de vídeos","D) Planilhas eletrônicas"], correta:"B" }
    ]
},
{
    nome: "Geografia e Atualidades",
    questoes: [
        { pergunta:"O aquecimento global está diretamente relacionado ao aumento de:", op:["A) Vulcões ativos","B) Gases de efeito estufa","C) Chuvas ácidas","D) Tsunamis"], correta:"B" },
        { pergunta:"Qual destes países é um grande produtor de petróleo e membro da OPEP?", op:["A) Brasil","B) Japão","C) Arábia Saudita","D) Canadá"], correta:"C" },
        { pergunta:"A floresta Amazônica se estende por vários países, mas sua maior parte está em:", op:["A) Brasil","B) Peru","C) Colômbia","D) Bolívia"], correta:"A" },
        { pergunta:"A sigla PIB significa:", op:["A) Produto Interno Bruto","B) Produto Internacional Básico","C) Processo Industrial Brasileiro","D) Programa de Integração Básica"], correta:"A" },
        { pergunta:"O movimento que defende o uso responsável dos recursos naturais é chamado de:", op:["A) Capitalismo","B) Socialismo","C) Ambientalismo","D) Industrialismo"], correta:"C" },
        { pergunta:"Qual organização internacional tem como um dos objetivos principais a defesa dos direitos humanos?", op:["A) FIFA","B) ONU","C) OMC","D) OTAN"], correta:"B" },
        { pergunta:"A maior floresta tropical do mundo é:", op:["A) Floresta Negra","B) Taiga","C) Amazônia","D) Cerrado"], correta:"C" },
        { pergunta:"O processo de urbanização está relacionado ao:", op:["A) Aumento de áreas rurais","B) Crescimento de cidades","C) Redução de serviços públicos","D) Diminuição da população"], correta:"B" },
        { pergunta:"A sigla OMS significa:", op:["A) Organização Mundial da Saúde","B) Organização Militar Sul-americana","C) Ordem Médica Internacional","D) Organização Mínima de Saúde"], correta:"A" },
        { pergunta:"A camada de ozônio é importante porque:", op:["A) Aumenta a temperatura","B) Filtra grande parte da radiação UV","C) Produz oxigênio diretamente","D) Cria ventos fortes"], correta:"B" }
    ]
}
];

// ------------------------------------------------------------------------
// VARIÁVEIS DE CONTROLE
// ------------------------------------------------------------------------

let catAtual = null;
let idx = 0;
let acertos = 0;
let tempoTotal = 20;
let tempoAtual = 20;
let timerInterval;
let quizFinalizado = false;
let nomeJogador = "";

// ------------------------------------------------------------------------
// RANKING (LOCALSTORAGE)
// ------------------------------------------------------------------------

function obterRanking() {
    const dados = localStorage.getItem("quizRanking");
    if (!dados) return [];
    try {
        return JSON.parse(dados);
    } catch(e) {
        return [];
    }
}

function salvarRanking(lista) {
    localStorage.setItem("quizRanking", JSON.stringify(lista));
}

function salvarResultadoAtualNoRanking() {
    const ranking = obterRanking();
    const dataHora = new Date().toLocaleString();
    const categoriaNome = categorias[catAtual].nome;
    ranking.push({
        nome: nomeJogador || "Sem nome",
        categoria: categoriaNome,
        pontuacao: acertos,
        total: categorias[catAtual].questoes.length,
        dataHora: dataHora
    });
    salvarRanking(ranking);
    carregarRanking();
}

function carregarRanking() {
    const ranking = obterRanking();
    renderizarRanking(ranking);
}

function montarOpcoesFiltroCategoria() {
    const select = document.getElementById("filtroCategoria");
    // limpa e recria
    select.innerHTML = `<option value="todas">Todas</option>`;
    categorias.forEach(c => {
        const opt = document.createElement("option");
        opt.value = c.nome;
        opt.textContent = c.nome;
        select.appendChild(opt);
    });
}

function renderizarRanking(ranking) {
    const filtroCat = document.getElementById("filtroCategoria").value;
    const filtroNome = document.getElementById("filtroNome").value.trim().toLowerCase();

    let lista = ranking.slice();

    if (filtroCat && filtroCat !== "todas") {
        lista = lista.filter(item => item.categoria === filtroCat);
    }

    if (filtroNome !== "") {
        lista = lista.filter(item => item.nome.toLowerCase().includes(filtroNome));
    }

    // ordenar por pontuação (desc) e depois por nome
    lista.sort((a, b) => {
        if (b.pontuacao !== a.pontuacao) {
            return b.pontuacao - a.pontuacao;
        }
        return a.nome.localeCompare(b.nome);
    });

    const tbody = document.getElementById("rankingBody");
    tbody.innerHTML = "";

    if (lista.length === 0) {
        const tr = document.createElement("tr");
        const td = document.createElement("td");
        td.colSpan = 4;
        td.textContent = "Ainda não há registros no ranking.";
        td.style.textAlign = "center";
        tr.appendChild(td);
        tbody.appendChild(tr);
        return;
    }

    lista.forEach(item => {
        const tr = document.createElement("tr");

        const tdNome = document.createElement("td");
        tdNome.textContent = item.nome;

        const tdCat = document.createElement("td");
        tdCat.textContent = item.categoria;

        const tdPont = document.createElement("td");
        tdPont.textContent = item.pontuacao + " / " + item.total;

        const tdData = document.createElement("td");
        tdData.textContent = item.dataHora;

        tr.appendChild(tdNome);
        tr.appendChild(tdCat);
        tr.appendChild(tdPont);
        tr.appendChild(tdData);

        tbody.appendChild(tr);
    });
}

// ------------------------------------------------------------------------
// TELA INICIAL
// ------------------------------------------------------------------------

function montarTelaCategorias() {
    let html = "";
    categorias.forEach((c, i) => {
        html += `<div class="categoriaBtn" onclick="iniciarCategoria(${i})">${c.nome}</div>`;
    });
    document.getElementById("listaCategorias").innerHTML = html;
}

// ------------------------------------------------------------------------
// INICIAR CATEGORIA
// ------------------------------------------------------------------------

function iniciarCategoria(indice) {
    const inputNome = document.getElementById("nomeJogadorInput");
    const nome = inputNome.value.trim();

    if (nome === "") {
        alert("Por favor, digite seu nome antes de escolher a categoria.");
        return;
    }

    nomeJogador = nome;
    catAtual = indice;
    idx = 0;
    acertos = 0;
    quizFinalizado = false;

    transicao("telaCategorias", "telaQuiz");
    carregarQuestao();
    iniciarTimer();
}

// ------------------------------------------------------------------------
// TRANSIÇÃO SUAVE
// ------------------------------------------------------------------------

function transicao(saindo, entrando) {
    const t1 = document.getElementById(saindo);
    const t2 = document.getElementById(entrando);

    t1.classList.add("hidden");
    setTimeout(() => {
        t1.style.display = "none";
        t2.style.display = "block";
        setTimeout(() => t2.classList.remove("hidden"), 50);
    }, 500);
}

// ------------------------------------------------------------------------
// CARREGAR QUESTÃO
// ------------------------------------------------------------------------

function carregarQuestao() {
    const cat = categorias[catAtual];
    const q = cat.questoes[idx];

    document.getElementById("nomeCategoria").innerText = cat.nome;
    document.getElementById("pergunta").innerText = q.pergunta;

    let html = "";
    q.op.forEach(op => {
        const id = "op" + op[0];
        html += `<div class="opcao" id="${id}">${op}</div>`;
    });

    document.getElementById("opcoes").innerHTML = html;
    document.getElementById("status").innerHTML = "";
    document.getElementById("resultadoFinal").innerHTML = "";

    atualizarProgresso();
    resetarTimer();
}

// ------------------------------------------------------------------------
// BARRA DE PROGRESSO
// ------------------------------------------------------------------------

function atualizarProgresso() {
    const total = categorias[catAtual].questoes.length;
    const perc = (idx / total) * 100;
    document.getElementById("progBar").style.width = perc + "%";
}

// ------------------------------------------------------------------------
// TIMER
// ------------------------------------------------------------------------

function iniciarTimer() {
    clearInterval(timerInterval);
    tempoAtual = tempoTotal;

    timerInterval = setInterval(() => {
        tempoAtual--;
        const perc = (tempoAtual / tempoTotal) * 100;
        document.getElementById("timerBar").style.width = perc + "%";

        if (tempoAtual <= 0) {
            clearInterval(timerInterval);
            document.getElementById("status").innerHTML = "<b style='color:red'>Tempo esgotado!</b>";
            setTimeout(proximaQuestao, 1500);
        }
    }, 1000);
}

function resetarTimer() {
    tempoAtual = tempoTotal;
    document.getElementById("timerBar").style.width = "100%";
    iniciarTimer();
}

// ------------------------------------------------------------------------
// PRÓXIMA QUESTÃO
// ------------------------------------------------------------------------

function proximaQuestao() {
    idx++;

    if (idx >= categorias[catAtual].questoes.length) {
        finalizarCategoria();
        return;
    }

    carregarQuestao();
}

// ------------------------------------------------------------------------
// FINALIZAR CATEGORIA + BOTÃO DE REINÍCIO + SALVAR RANKING
// ------------------------------------------------------------------------

function finalizarCategoria() {
    clearInterval(timerInterval);
    quizFinalizado = true;

    document.getElementById("pergunta").innerHTML = "Categoria concluída!";
    document.getElementById("opcoes").innerHTML = "";
    document.getElementById("status").innerHTML = "";

    salvarResultadoAtualNoRanking();

    document.getElementById("resultadoFinal").innerHTML = `
        ${nomeJogador}, você acertou ${acertos} de ${categorias[catAtual].questoes.length} questões!
        <br><br>
        <button id="btnReinicio" onclick="reiniciarTudo()">Reiniciar Quiz</button>
    `;

    document.getElementById("progBar").style.width = "100%";
    document.getElementById("timerBar").style.width = "0%";
}

// ------------------------------------------------------------------------
// FUNÇÃO DE REINÍCIO
// ------------------------------------------------------------------------

function reiniciarTudo() {
    location.reload();
}

// ------------------------------------------------------------------------
// RECEBER COMANDOS DO ESP32
// ------------------------------------------------------------------------

setInterval(() => {

    if (catAtual === null || quizFinalizado) return;

    fetch("ultimo_comando.txt?cache=" + Math.random())
    .then(r => r.text())
    .then(cmd => {

        cmd = cmd.trim();
        if (cmd === "") return;

        const correta = categorias[catAtual].questoes[idx].correta;

        // Marcação visual do botão pressionado
        if (["A","B","C","D"].includes(cmd)) {
            const b = document.getElementById("op" + cmd);
            if (b) b.classList.add("pressed");
        }

        setTimeout(() => {

            if (cmd === "PULAR") {

                document.getElementById("status").innerHTML =
                    "<b>Questão pulada!</b>";

                proximaQuestao();
            }

            else if (["A","B","C","D"].includes(cmd)) {

                const b = document.getElementById("op" + cmd);

                if (cmd === correta) {
                    if (b) b.classList.add("correto");
                    acertos++;
                    document.getElementById("status").innerHTML =
                        "<b style='color:green'>Correto!</b>";
                } else {
                    if (b) b.classList.add("errado");
                    document.getElementById("status").innerHTML =
                        "<b style='color:red'>Errado! Correta: " + correta + "</b>";
                }

                clearInterval(timerInterval);

                setTimeout(() => {
                    proximaQuestao();
                }, 1500);
            }

            // limpar comando
            fetch("limpar.php");

        }, 250);

    });

}, 800);

// ------------------------------------------------------------------------
// INICIALIZAÇÃO
// ------------------------------------------------------------------------

montarTelaCategorias();
montarOpcoesFiltroCategoria();
carregarRanking();

// filtros do ranking
document.getElementById("filtroCategoria").addEventListener("change", () => {
    renderizarRanking(obterRanking());
});

document.getElementById("filtroNome").addEventListener("input", () => {
    renderizarRanking(obterRanking());
});

</script>

</body>
</html>
