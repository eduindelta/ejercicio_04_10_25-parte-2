<?php

$contadorPares = 0;
$contadorImpares = 0;

for ($i = 1; $i <= 50; $i++) {
    if ($i % 2 == 0) {
        $contadorPares++;
    } else {
        $contadorImpares++;
    }
}

echo "Cantidad de números pares: " . $contadorPares . "<br>";
echo "Cantidad de números impares: " . $contadorImpares;

?>