<?php

$numeroSecreto = 15;
$intento = 1;

while ($intento != $numeroSecreto) {
    echo "Intento con el número $intento... No es el correcto.\n";
    $intento++;
}

echo "¡Adivinado! El número secreto era $intento.";

?>