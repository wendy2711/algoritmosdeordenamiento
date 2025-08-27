<?php
function mergeSortPalabras($lista) {
    /**
     * Ordena una lista de palabras alfabéticamente usando Merge Sort
     */
    if (count($lista) <= 1) {
        return $lista;
    }
    
    // Dividir la lista en dos mitades
    $medio = (int)(count($lista) / 2);
    $izquierda = array_slice($lista, 0, $medio);
    $derecha = array_slice($lista, $medio);
    
    // Ordenar recursivamente cada mitad
    $izquierda = mergeSortPalabras($izquierda);
    $derecha = mergeSortPalabras($derecha);
    
    // Combinar las mitades ordenadas
    return merge($izquierda, $derecha);
}

function merge($izquierda, $derecha) {
    /**
     * Combina dos listas ordenadas en una sola lista ordenada
     */
    $resultado = [];
    $i = $j = 0;
    
    while ($i < count($izquierda) && $j < count($derecha)) {
        // Comparación alfabética (case-insensitive)
        if (strcasecmp($izquierda[$i], $derecha[$j]) <= 0) {
            $resultado[] = $izquierda[$i];
            $i++;
        } else {
            $resultado[] = $derecha[$j];
            $j++;
        }
    }
    
    // Agregar los elementos restantes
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

// Ejemplo de uso
echo "2. MERGE SORT - Ordenamiento Alfabético "."\n";
$palabras = ["manzana", "Banana", "cereza", "árbol", "Zapato", "avión", "Casa"];
echo "Lista original: " . implode(", ", $palabras) . "\n";
echo "Lista ordenada: " . implode(", ", mergeSortPalabras($palabras)) . "\n \n";
?>