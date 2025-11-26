<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="utf-8">
<title>Quiz Educacional - ESP32 + OpenAI</title>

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

        <!-- NOME DO JOGADOR -->
        <div class="linhaNome">
            <label for="nomeJogadorInput">Digite seu nome: </label><br>
            <input id="nomeJogadorInput" type="text" placeholder="Seu nome">
            <div style="font-size:13px; color:#666; margin-top:5px;">
                O nome será usado no ranking.
            </div>
        </div>

        <div id="listaCategorias"></div>

        <!-- RANKING -->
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
                <tbody id="rankingBody"></tbody>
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
// =======================================================================
// CHAVE DA OPENAI (INSIRA A SUA AQUI)
// =======================================================================
const OPENAI_API_KEY = "";

// =======================================================================
// CATEGORIAS (APENAS TÍTULOS; QUESTÕES VÊM DA IA)
// =======================================================================
const categorias = [
    "Conhecimentos Gerais Avançados",
    "História Avançada",
    "Ciências da Natureza",
    "Matemática e Lógica",
    "Tecnologia e Computação",
    "Geografia e Atualidades",
    "Quimíca Avançada",
    "Física Avançada",
    "Astronomia e Astrofísica"
];

// =======================================================================
// VARIÁVEIS DE CONTROLE
// =======================================================================
let catAtual = null;
let idx = 0;
let acertos = 0;
let tempoTotal = 20;
let tempoAtual = 20;
let timerInterval;
let quizFinalizado = false;
let nomeJogador = "";
let questoesAtuais = [];

// =======================================================================
// TELA INICIAL - MONTAR CATEGORIAS
// =======================================================================
function montarTelaCategorias() {
    let html = "";
    categorias.forEach((nome, i) => {
        html += `<div class="categoriaBtn" onclick="iniciarCategoria(${i})">${nome}</div>`;
    });
    document.getElementById("listaCategorias").innerHTML = html;

    // popular filtro do ranking
    const selectFiltro = document.getElementById("filtroCategoria");
    categorias.forEach(c => {
        let opt = document.createElement("option");
        opt.value = c;
        opt.textContent = c;
        selectFiltro.appendChild(opt);
    });
}

// =======================================================================
// GERAR QUESTÕES VIA OPENAI
// =======================================================================
async function gerarQuestoesIA(categoriaNome) {

    if (!OPENAI_API_KEY || OPENAI_API_KEY === "SUA_CHAVE_AQUI") {
        alert("Defina sua chave OpenAI na constante OPENAI_API_KEY no código.");
        return null;
    }

    const prompt = `
Gere exatamente 10 questões de múltipla escolha DIFÍCEIS.
Retorne APENAS um JSON válido, SEM comentários, SEM explicações.

FORMATO OBRIGATÓRIO:

[
  {
    "pergunta": "texto da pergunta",
    "op": ["A) alternativa 1","B) alternativa 2","C) alternativa 3","D) alternativa 4"],
    "correta": "A"
  }
]

Regras:
- Tema: ${categoriaNome}
- Nível: Avançado
- Questões desafiadoras
- Não escreva nada fora do JSON.
-Evite que a questão correta seja o tamanho maior do que todas as outras. Todas as respostas devem ter tamanho parecido, com pegadinhas entre si.
`;

    const resposta = await fetch("https://api.openai.com/v1/chat/completions", {
        method: "POST",
        headers: {
            "Authorization": `Bearer ${OPENAI_API_KEY}`,
            "Content-Type": "application/json"
        },
        body: JSON.stringify({
            model: "gpt-4o-mini",
            messages: [
                { role: "system", content: "Você gera apenas JSON válido, sem explicações." },
                { role: "user", content: prompt }
            ],
            temperature: 0.9
        })
    });

    const dados = await resposta.json();

    if (dados.error) {
        console.log("ERRO DA API:", dados.error);
        alert("Falha ao gerar questões. Verifique a chave e tente novamente.");
        return null;
    }

    let texto = (dados.choices[0].message.content || "").trim();

    // Tentar recortar apenas o array JSON
    const inicio = texto.indexOf("[");
    const fim = texto.lastIndexOf("]") + 1;
    if (inicio === -1 || fim === -1) {
        console.log("Resposta sem colchetes de array:", texto);
        alert("A resposta da IA não veio em formato de lista JSON. Tente novamente.");
        return null;
    }

    texto = texto.substring(inicio, fim);

    try {
        const json = JSON.parse(texto);
        return json;
    } catch (e) {
        console.log("JSON inválido recebido:", texto);
        alert("A resposta da IA veio em JSON inválido. Tente novamente.");
        return null;
    }
}

// =======================================================================
// INICIAR CATEGORIA (BUSCA QUESTÕES DA IA)
// =======================================================================
async function iniciarCategoria(indice) {

    const nome = document.getElementById("nomeJogadorInput").value.trim();
    if (nome === "") {
        alert("Por favor, digite seu nome antes de escolher a categoria.");
        return;
    }

    nomeJogador = nome;
    catAtual = indice;
    const categoriaNome = categorias[indice];

    questoesAtuais = await gerarQuestoesIA(categoriaNome);
    if (!questoesAtuais) return;

    idx = 0;
    acertos = 0;
    quizFinalizado = false;

    transicao("telaCategorias", "telaQuiz");
    carregarQuestao();
    iniciarTimer();
}

// =======================================================================
// TRANSIÇÃO SUAVE ENTRE TELAS
// =======================================================================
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

// =======================================================================
// CARREGAR QUESTÃO NA TELA
// =======================================================================
function carregarQuestao() {
    const q = questoesAtuais[idx];
    document.getElementById("nomeCategoria").innerText = categorias[catAtual];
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

// =======================================================================
// BARRA DE PROGRESSO
// =======================================================================
function atualizarProgresso() {
    const total = questoesAtuais.length;
    const perc = (idx / total) * 100;
    document.getElementById("progBar").style.width = perc + "%";
}

// =======================================================================
// TIMER
// =======================================================================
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

// =======================================================================
// PRÓXIMA QUESTÃO
// =======================================================================
function proximaQuestao() {
    idx++;
    if (idx >= questoesAtuais.length) {
        finalizarCategoria();
        return;
    }
    carregarQuestao();
}

// =======================================================================
// FINALIZAR CATEGORIA + BOTÃO REINÍCIO + RANKING
// =======================================================================
function finalizarCategoria() {
    clearInterval(timerInterval);
    quizFinalizado = true;

    document.getElementById("pergunta").innerHTML = "Categoria concluída!";
    document.getElementById("opcoes").innerHTML = "";
    document.getElementById("status").innerHTML = "";

    salvarResultadoAtualNoRanking();

    document.getElementById("resultadoFinal").innerHTML = `
        ${nomeJogador}, você acertou ${acertos} de ${questoesAtuais.length} questões!
        <br><br>
        <button id="btnReinicio" onclick="reiniciarTudo()">Reiniciar Quiz</button>
    `;

    document.getElementById("progBar").style.width = "100%";
    document.getElementById("timerBar").style.width = "0%";
}

function reiniciarTudo() {
    location.reload();
}

// =======================================================================
// RANKING (LOCALSTORAGE)
// =======================================================================
function obterRanking() {
    const dados = localStorage.getItem("quizRanking");
    if (!dados) return [];
    try {
        return JSON.parse(dados);
    } catch {
        return [];
    }
}

function salvarRanking(lista) {
    localStorage.setItem("quizRanking", JSON.stringify(lista));
}

function salvarResultadoAtualNoRanking() {
    const ranking = obterRanking();
    const dataHora = new Date().toLocaleString();
    ranking.push({
        nome: nomeJogador,
        categoria: categorias[catAtual],
        pontuacao: acertos,
        total: questoesAtuais.length,
        dataHora
    });
    salvarRanking(ranking);
    carregarRanking();
}

function carregarRanking() {
    renderizarRanking(obterRanking());
}

function renderizarRanking(lista) {
    const filtroCat = document.getElementById("filtroCategoria").value;
    const filtroNome = document.getElementById("filtroNome").value.trim().toLowerCase();

    let dados = lista.slice();

    if (filtroCat !== "todas") {
        dados = dados.filter(r => r.categoria === filtroCat);
    }

    if (filtroNome) {
        dados = dados.filter(r => r.nome.toLowerCase().includes(filtroNome));
    }

    dados.sort((a, b) => b.pontuacao - a.pontuacao);

    const tbody = document.getElementById("rankingBody");
    tbody.innerHTML = "";

    if (dados.length === 0) {
        tbody.innerHTML = `<tr><td colspan="4" style="text-align:center;">Nenhum registro encontrado.</td></tr>`;
        return;
    }

    dados.forEach(r => {
        tbody.innerHTML += `
            <tr>
                <td>${r.nome}</td>
                <td>${r.categoria}</td>
                <td>${r.pontuacao} / ${r.total}</td>
                <td>${r.dataHora}</td>
            </tr>
        `;
    });
}

// =======================================================================
// ESP32 (MESMO ESQUEMA DE ANTES)
// =======================================================================
setInterval(() => {

    if (catAtual === null || quizFinalizado || !questoesAtuais.length) return;

    fetch("ultimo_comando.txt?cache=" + Math.random())
        .then(r => r.text())
        .then(cmd => {

            cmd = cmd.trim();
            if (cmd === "") return;

            const correta = questoesAtuais[idx].correta;

            if (["A","B","C","D"].includes(cmd)) {
                const b = document.getElementById("op" + cmd);
                if (b) b.classList.add("pressed");
            }

            setTimeout(() => {

                if (cmd === "PULAR") {
                    document.getElementById("status").innerHTML = "<b>Questão pulada!</b>";
                    proximaQuestao();
                }

                else if (["A","B","C","D"].includes(cmd)) {

                    const b = document.getElementById("op" + cmd);

                    if (cmd === correta) {
                        if (b) b.classList.add("correto");
                        acertos++;
                        document.getElementById("status").innerHTML = "<b style='color:green'>Correto!</b>";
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

                fetch("limpar.php");

            }, 250);

        });

}, 800);

// =======================================================================
// INICIALIZAÇÃO
// =======================================================================
montarTelaCategorias();
carregarRanking();

document.getElementById("filtroCategoria").addEventListener("change", () => {
    renderizarRanking(obterRanking());
});

document.getElementById("filtroNome").addEventListener("input", () => {
    renderizarRanking(obterRanking());
});

</script>

</body>
</html>
