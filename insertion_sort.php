<?php

function ordenarInsercion($arreglo) {
    $n = count($arreglo);
    
    for ($i = 1; $i < $n; $i++) {
        $clave = $arreglo[$i];
        $j = $i - 1;
        
        // aca se mueven los elementos 
        while ($j >= 0 && strcasecmp($arreglo[$j], $clave) > 0) {
            $arreglo[$j + 1] = $arreglo[$j];
            $j = $j - 1;
        }
        $arreglo[$j + 1] = $clave;
    }
    return $arreglo;
}

//nombres desordenados
$nombresDesordenados = ["Maria", "carlos", "Ana", "berto", "Elena", "david", "Francisco"];

echo "=== ALGORITMO INSERTION SORT ===\n";
echo "Lista antes de ordenar: " . implode(", ", $nombresDesordenados) . "\n";

// Ordenar la lista alfabeticamente
$nombresOrdenados = ordenarInsercion($nombresDesordenados);

echo "Lista despues de ordenar: " . implode(", ", $nombresOrdenados) . "\n";
?>