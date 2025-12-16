<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Inicialização do Sistema</title>

<style>
body{
    margin:0;
    background:black;
    color:#00ff00;
    font-family: Consolas, monospace;
    font-size:14px;
    padding:20px;
    overflow:hidden;
}

#terminal-container{
    height:100vh;
    overflow-y:auto;
}

#terminal{
    white-space: pre-line;
}

.cursor{
    display:inline-block;
    width:10px;
    height:16px;
    background:#00ff00;
    animation: blink 1s step-start infinite;
}

@keyframes blink{
    50% { opacity:0; }
}
</style>
</head>

<body>

<div id="terminal-container">
    <div id="terminal"></div>
    <span class="cursor"></span>
</div>

<script>
const terminal = document.getElementById("terminal");
const container = document.getElementById("terminal-container");

/*
  Simulação educacional de inicialização de sistema seguro
  Conteúdo fictício
*/

const linhas = [
"Sistema Seguro - Inicialização v1.0.3",
"DIREITOS RESERVADOS (C) Secure Systems",
"",
"[INFO] Inicializando kernel...",
"[OK] Kernel carregado com sucesso.",
"[INFO] Carregando módulos básicos...",
"[OK] Gerenciador de memória ativo.",
"[OK] Escalonador de processos em execução.",
"[OK] Subsistema de entrada e saída pronto.",
"",
"[INFO] Ativando camada de segurança...",
"[OK] Firewall inicializado.",
"[OK] Sistema de detecção de intrusão ativo.",
"[AVISO] Tentativas de acesso não autorizado serão registradas.",
"",
"[INFO] Estabelecendo conexões externas...",
"[OK] Conexão local estabelecida.",
"[INFO] Solicitando permissões externas...",
"[ERRO] Permissão negada pela autoridade remota.",
"[INFO] Execução local autorizada.",
"",
"[INFO] Verificando sessões de usuário...",
"[OK] Sessão administrativa ativa.",
"[OK] Sessão de aluno ativa.",
"[AVISO] Sessão com privilégios reduzidos detectada.",
"",
"[INFO] Carregando módulos criptográficos...",
"[OK] Criptografia clássica carregada.",
"[OK] Módulo de Cifra de César pronto.",
"[OK] Mapeamento do alfabeto concluído.",
"",
"[TESTE] Entrada: fogo",
"[TESTE] Chave: 3",
"[RESULTADO] Saída: IRJR",
"",
"[INFO] Executando rotinas de validação...",
"[INFO] Testando espaço de chaves...",
"[INFO] Chave = 1 rejeitada.",
"[INFO] Chave = 2 rejeitada.",
"[INFO] Chave = 3 aceita.",
"[OK] Chave correta identificada.",
"",
"[NOTA] Tentativas manuais de senha são ineficientes.",
"[NOTA] Criptografia baseia-se em matemática.",
"",
"[INFO] Limpando dados temporários...",
"[OK] Rastros de execução removidos.",
"[OK] Cache limpo.",
"",
"[INFO] Revisão de autenticação...",
"[INFO] Sessão não autorizada encerrada.",
"[OK] Integridade do sistema preservada.",
"",
"[INFO] Carregando interface gráfica...",
"[OK] Folhas de estilo aplicadas.",
"[OK] Motor de scripts pronto.",
"[OK] Componentes da interface renderizados.",
"",
"[INFO] Alternando para modo apresentação...",
"[OK] Sistema pronto.",
"",
"Redirecionando para o sistema principal em:",
"3",
"2",
"1",
"",
"Acesso autorizado."
];

let i = 0;

function escreverLinha(){
    if(i < linhas.length){
        terminal.innerHTML += linhas[i] + "\n";
        i++;

        // ✅ AUTO-SCROLL
        container.scrollTop = container.scrollHeight;

        let tempo = 300 + Math.random() * 300;
        setTimeout(escreverLinha, tempo);
    } else {
        setTimeout(() => {
            window.location.href = "index.php";
        }, 3000);
    }
}

escreverLinha();
</script>

</body>
</html>




















