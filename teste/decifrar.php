<?php
include "funcoes.php";

$resultado = "";
$explicacao = [];

if ($_POST) {
    $texto = $_POST['texto'];
    $chave = (int)$_POST['chave'];

    $alfabeto = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    $tam = strlen($alfabeto);
    $texto = strtoupper($texto);

    for ($i = 0; $i < strlen($texto); $i++) {
        $letra = $texto[$i];
        $pos = strpos($alfabeto, $letra);

        if ($pos !== false) {
            $novaPos = ($pos - $chave + $tam) % $tam;
            $novaLetra = $alfabeto[$novaPos];
            $resultado .= $novaLetra;

            $explicacao[] =
                "Letra <b>$letra</b> → posição <b>$pos</b> | 
                 $pos - $chave = <b>$novaPos</b> → <b>$novaLetra</b>";
        } else {
            $resultado .= $letra;
            $explicacao[] =
                "Caractere <b>$letra</b> não está no alfabeto";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Decifrar Texto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

<nav class="navbar navbar-expand-lg">
  <div class="container">
    <span class="navbar-brand text-white"> CIFRADOR</span>
     <div class="navbar-nav">
      <a class="nav-link active" href="index.php">Cifrar Texto</a>
      <a class="nav-link" href="decifrar.php">Decifrar Texto</a>
      <a class="nav-link" href="arquivo-cifrar.php">Cifrar Arquivo</a>
      <a class="nav-link" href="arquivo-decifrar.php">Decifrar Arquivo</a>
      <a class="nav-link" href="quebrar-cifra.php">quebrar-cifra</a>
    </div>
  </div>
</nav>

<div class="container mt-5">
    <div class="card p-4">
        <h2 class="text-center text-warning"> Decifrar Texto</h2>

        <form method="POST">
            <input type="text" name="texto" class="form-control mb-3" placeholder="Digite o texto cifrado" required>
            <input type="number" name="chave" class="form-control mb-3" value="3">
            <button class="btn btn-custom w-100">Decifrar</button>
        </form>

        <?php if ($resultado): ?>
            <div class="explicacao-box">
    <h5>Resultado:</h5>
    <p class="resultado-texto"><?= htmlspecialchars($resultado) ?></p>

    <hr>
    <h6>Passo a passo:</h6>
    <ul>
        <?php foreach ($explicacao as $linha): ?>
            <li><?= $linha ?></li>
        <?php endforeach; ?>
    </ul>
</div>

        <?php endif; ?>
    </div>
</div>

</body>
</html>
