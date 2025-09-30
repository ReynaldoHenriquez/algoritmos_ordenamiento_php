<?php

function ordenarMezcla($arreglo) {

    if (count($arreglo) <= 1) {
        return $arreglo;
    }
    
    // se divide el arreglo en dos partes
    $medio = floor(count($arreglo) / 2);
    $izquierda = array_slice($arreglo, 0, $medio);
    $derecha = array_slice($arreglo, $medio);
    
    // se ordena recursivamente ambas mitades
    $izquierda = ordenarMezcla($izquierda);
    $derecha = ordenarMezcla($derecha);
    
    // se mezclan las mitades ordenadas
    return mezclar($izquierda, $derecha);
}

function mezclar($izquierda, $derecha) {
    $resultado = [];
    $i = 0;
    $j = 0;
    
    while ($i < count($izquierda) && $j < count($derecha)) {
        if (strcasecmp($izquierda[$i], $derecha[$j]) < 0) {
            $resultado[] = $izquierda[$i];
            $i++;
        } else {
            $resultado[] = $derecha[$j];
            $j++;
        }
    }
    
    while ($i < count($izquierda)) {
        $resultado[] = $izquierda[$i];
        $i++;
    }
    
    while ($j < count($derecha)) {
        $resultado[] = $derecha[$j];
        $j++;
    }
    
    return $resultado;
}

//palabras desordenadas
$palabrasDesordenadas = ["manzana", "Zorro", "banana", "árbol", "casa", "Elefante", "gato"];

echo "=== ALGORITMO MERGE SORT ===\n";
echo "Lista antes de ordenar: " . implode(", ", $palabrasDesordenadas) . "\n";

// se ordena la lista alfabeticamente
$palabrasOrdenadas = ordenarMezcla($palabrasDesordenadas);

echo "Lista despues de ordenar: " . implode(", ", $palabrasOrdenadas) . "\n";
?>