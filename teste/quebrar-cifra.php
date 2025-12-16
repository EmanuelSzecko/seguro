<?php
include "funcoes.php";

$resultados = [];

if ($_POST) {
    $texto = strtoupper($_POST['texto']);

    // Testa todas as chaves possíveis
    for ($chave = 1; $chave <= 25; $chave++) {
        $textoDecifrado = cifraAlfabeto($texto, $chave, "decifrar");
        $resultados[] = [
            'chave' => $chave,
            'texto' => $textoDecifrado
        ];
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Quebrar Cifra de César</title>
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
        <h2 class="text-center text-danger">💥 Quebrando a Cifra de César</h2>

        <p class="text-center text-secondary">
            Aqui o programa testa <b>todas as chaves possíveis</b> até encontrar o texto correto.
        </p>

        <form method="POST">
            <input type="text" name="texto" class="form-control mb-3"
                   placeholder="Digite o texto cifrado" required>

            <button class="btn btn-danger w-100">Tentar Quebrar</button>
        </form>

        <?php if ($resultados): ?>
            <div class="explicacao-box">
                <h6>🔍 Tentativas:</h6>
                <ul>
                    <?php foreach ($resultados as $tentativa): ?>
                        <li>
                            <b>Chave <?= $tentativa['chave'] ?>:</b>
                            <?= htmlspecialchars($tentativa['texto']) ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
