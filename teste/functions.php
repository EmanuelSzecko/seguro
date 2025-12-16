<?php
function cifraCesar($texto, $chave, $cifrar = true) {

    $alfabeto = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
    $texto = strtoupper($texto);
    $resultado = "";

    for ($i = 0; $i < strlen($texto); $i++) {
        $letra = $texto[$i];

        if (strpos($alfabeto, $letra) !== false) {
            $pos = strpos($alfabeto, $letra);

            if ($cifrar) {
                $novaPos = ($pos + $chave) % 26;
            } else {
                $novaPos = ($pos - $chave + 26) % 26;
            }

            $resultado .= $alfabeto[$novaPos];
        } else {
            $resultado .= $letra;
        }
    }

    return $resultado;
}
