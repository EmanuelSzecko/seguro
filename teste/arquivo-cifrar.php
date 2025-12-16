<?php
// ===============================
// FUNÇÃO CIFRA DE CÉSAR
// ===============================
function cifrarCesar($texto, $chave) {
    $resultado = "";
    $chave = $chave % 26;

    for ($i = 0; $i < strlen($texto); $i++) {
        $letra = $texto[$i];

        if (ctype_alpha($letra)) {
            $ascii = ord($letra);
            $base = ctype_upper($letra) ? 65 : 97;
            $nova = (($ascii - $base + $chave) % 26) + $base;
            $resultado .= chr($nova);
        } else {
            $resultado .= $letra;
        }
    }

    return strtoupper($resultado);
}

// ===============================
// PROCESSAMENTO
// ===============================
if (isset($_POST['cifrar'])) {
    $chave = intval($_POST['chave']);
    $conteudo = file_get_contents($_FILES['arquivo']['tmp_name']);

    $cifrado = cifrarCesar($conteudo, $chave);

    $nomeArquivo = "arquivo_cifrado.txt";
    file_put_contents($nomeArquivo, $cifrado);

    header("Content-Type: text/plain");
    header("Content-Disposition: attachment; filename=$nomeArquivo");
    readfile($nomeArquivo);
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Cifrar Arquivo</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: radial-gradient(circle at top, #1b0033, #050510 60%);
    color: white;
    min-height: 100vh;
}

/* ===== NAVBAR ===== */
.navbar{
    background: linear-gradient(90deg, #7b00ff, #ff004c);
    padding: 15px;
}
.navbar-brand{
    color: white !important;
    font-size: 22px;
    font-weight: bold;
}
.nav-link{
    color: white !important;
    margin-left: 15px;
    font-weight: 500;
}
.nav-link:hover{
    text-decoration: underline;
}

/* ===== CARD CENTRAL ===== */
.caixa-principal{
    margin-top: 70px;
    background: #101026;
    border-radius: 20px;
    padding: 40px;
    box-shadow: 0 0 40px rgba(123,0,255,0.25);
}

h2{
    color: #ff3b3b;
    margin-bottom: 25px;
    text-align: center;
}

label{
    color: white;
}

/* ===== BOTÃO ===== */
.btn-estilo{
    background: linear-gradient(90deg, #00ff9d, #00b7ff);
    border: none;
    color: #000;
    font-weight: bold;
    border-radius: 30px;
    padding: 12px;
}
.btn-estilo:hover{
    opacity: 0.9;
}
</style>
</head>

<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar navbar-expand-lg">
  <div class="container">
    <a class="navbar-brand" href="index.php">CIFRADOR</a>
    <div class="collapse navbar-collapse justify-content-end">
      <ul class="navbar-nav">
        <li class="nav-item"><a class="nav-link" href="index.php">Cifrar Texto</a></li>
        <li class="nav-item"><a class="nav-link" href="decifrar.php">Decifrar Texto</a></li>
        <li class="nav-item"><a class="nav-link active" href="arquivo-cifrar.php">Cifrar Arquivo</a></li>
        <li class="nav-item"><a class="nav-link" href="arquivo-decifrar.php">Decifrar Arquivo</a></li>
        <li class="nav-item"><a class="nav-link" href="quebrar-cifra.php">quebrar-cifra</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- ===== CONTEÚDO ===== -->
<div class="container">
    <div class="caixa-principal">

        <h2>Cifrar Arquivo</h2>

        <p class="text-center mb-4">
            Envie um arquivo <b>.txt</b>, escolha uma <b>chave numérica</b>
            e o sistema aplicará a <b>Cifra de César</b>,
            gerando um novo arquivo cifrado para download.
        </p>

        <form method="post" enctype="multipart/form-data">
            <label>Arquivo (.txt)</label>
            <input type="file" name="arquivo" class="form-control mb-3" required>

            <label>Chave</label>
            <input type="number" name="chave" class="form-control mb-4" required>

            <button class="btn btn-estilo w-100" name="cifrar">
                Cifrar Arquivo
            </button>
        </form>

    </div>
</div>

</body>
</html>
