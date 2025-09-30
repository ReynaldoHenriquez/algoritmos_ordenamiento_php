<?php

function ordenarBurbuja($arreglo) {
    $n = count($arreglo);
    
    // se recorre todos los elementos del arreglo
    for ($i = 0; $i < $n - 1; $i++) {

        for ($j = 0; $j < $n - $i - 1; $j++) {

            if ($arreglo[$j] > $arreglo[$j + 1]) {

                $temporal = $arreglo[$j];
                $arreglo[$j] = $arreglo[$j + 1];
                $arreglo[$j + 1] = $temporal;
            }
        }
    }
    return $arreglo;
}

// numeros desordenados
$numerosDesordenados = [64, 34, 25, 12, 22, 11, 90, -5, 34, 0, -2];

echo "=== ALGORITMO BUBBLE SORT ===\n";
echo "Lista antes de ordenar: " . implode(", ", $numerosDesordenados) . "\n";

// Ordenar la lista
$numerosOrdenados = ordenarBurbuja($numerosDesordenados);

echo "Lista despues de ordenar: " . implode(", ", $numerosOrdenados) . "\n";
?>