<?php
function insertionSortNombres($lista) {
    /**
     * Ordena una lista de nombres alfabéticamente usando Insertion Sort
     */
    // Hacemos una copia para no modificar la lista original
    $listaOrdenada = $lista;
    
    for ($i = 1; $i < count($listaOrdenada); $i++) {
        $clave = $listaOrdenada[$i];
        $j = $i - 1;
        
        // Mover elementos mayores que la clave una posición adelante
        while ($j >= 0 && strcasecmp($listaOrdenada[$j], $clave) > 0) {
            $listaOrdenada[$j + 1] = $listaOrdenada[$j];
            $j--;
        }
        
        $listaOrdenada[$j + 1] = $clave;
    }
    
    return $listaOrdenada;
}

// Ejemplo de uso
echo "3. INSERTION SORT - Ordenamiento de Nombres\n";
$nombres = ["María", "carlos", "Ana", "juan", "Beatriz", "Alvaro", "Sofía"];
echo "Lista original: " . implode(", ", $nombres) . "\n";
echo "Lista ordenada: " . implode(", ", insertionSortNombres($nombres)) . "\n\n";
?>