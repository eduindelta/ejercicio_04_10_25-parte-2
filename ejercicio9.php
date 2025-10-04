<?php

$temperatura = 22;

if ($temperatura < 10) {
    echo "Temperatura Fría";
} elseif ($temperatura >= 10 && $temperatura <= 25) {
    echo "Temperatura Templada";
} else {
    echo "Temperatura Calurosa";
}

?>