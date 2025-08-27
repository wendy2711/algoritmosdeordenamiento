<?php
function bubbleSortDescendente($lista) {
    /**
     * Ordena una lista de números en orden descendente usando Bubble Sort
     */
    $n = count($lista);
    // Hacemos una copia para no modificar la lista original
    $listaOrdenada = $lista;
    
    for ($i = 0; $i < $n; $i++) {
        // Bandera para optimizar (si no hay cambios, la lista está ordenada)
        $swapped = false;
        
        for ($j = 0; $j < $n - $i - 1; $j++) {
            // Comparación para orden descendente
            if ($listaOrdenada[$j] < $listaOrdenada[$j + 1]) {
                // Intercambiamos elementos
                $temp = $listaOrdenada[$j];
                $listaOrdenada[$j] = $listaOrdenada[$j + 1];
                $listaOrdenada[$j + 1] = $temp;
                $swapped = true;
            }
        }
        
        // Si no hubo intercambios, la lista está ordenada
        if (!$swapped) {
            break;
        }
    }
    
    return $listaOrdenada;
}

// Ejemplo de uso
echo "1. BUBBLE SORT - Ordenamiento Descendente\n";
$numeros = [64, 34, 25, 12, 22, 11, 90, -5, 0, 64, -10, 7];
echo "Lista original: " . implode(", ", $numeros) . "\n";
echo "Lista ordenada: " . implode(", ", bubbleSortDescendente($numeros)) . "\n\n";
?>