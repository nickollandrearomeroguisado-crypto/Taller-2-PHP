<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Números Primos</title>
</head>
<body>

<?php
    $limite = $_GET['limite'];

    $contadorPrimos = 0;
    $listaPrimos = []; // aquí guardaremos los primos encontrados
    
    //Recorremos todos los números desde 2 hasta el límite
    //    (empezamos en 2 porque 0 y 1 no son primos)
    for ($num = 2; $num <= $limite; $num++) {

        $esPrimo = true; // asumimos que SÍ es primo, hasta que se demuestre lo contrario

        //Revisamos si $num es divisible por algún número entre 2 y él mismo-1
        for ($divisor = 2; $divisor < $num; $divisor++) {
            if ($num % $divisor == 0) {
                // si es divisible exactamente, NO es primo
                $esPrimo = false;
                break; // no seguimos revisando, ya sabemos que no es primo
            }
        }

        // Si despues revisar todo sigue siendo primo, lo contamos
        if ($esPrimo) {
            $contadorPrimos++;
            $listaPrimos[] = $num; // lo agregamos a la lista
        }

        $numeroInvertido = (int)strrev($limite);
    }

    echo "<h3>Números primos entre 1 y $limite:</h3>";
    echo "<p>" . implode(", ", $listaPrimos) . "</p>";
    // echo "<h3>Cantidad de primos encontrados: $contadorPrimos</h3>";
    echo "<h3>El Número primo de $limite es: $numeroInvertido</h3>";
?>

</body>
</html>