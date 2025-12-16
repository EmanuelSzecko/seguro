<?php
function cifraAlfabeto($texto, $chave, $acao) {
    $alfabeto = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    $tam = strlen($alfabeto);
    $texto = strtoupper($texto);
    $resultado = "";

    for ($i = 0; $i < strlen($texto); $i++) {
        $letra = $texto[$i];
        $pos = strpos($alfabeto, $letra);

        if ($pos !== false) {
            if ($acao == "cifrar") {
                $novaPos = ($pos + $chave) % $tam;
            } else {
                $novaPos = ($pos - $chave + $tam) % $tam;
            }
            $resultado .= $alfabeto[$novaPos];
        } else {
            $resultado .= $letra;
        }
    }

    return $resultado;
}
