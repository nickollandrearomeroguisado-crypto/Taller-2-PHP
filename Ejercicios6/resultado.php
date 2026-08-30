<?php
     $numero = $_GET['limite']; //el número de la tabla que queremos mostrar

     for ($i = 1; $i <= 10; $i += 2) {
        //Como i avanza de 2 en 2, en cada vuelta mostramos
        //el número actual (i) Y el siguiente (i + 1)

        $resultado1 = $numero * $i;
        $resultado2 = $numero * ($i + 1);

        echo "$numero x $i = $resultado1 <br>";
        echo "$numero x " . ($i + 1) . " = $resultado2 <br>";
    
    } 
    
    // $numero = $_GET['limite'];
    // $i = 1; //contador inicial

    // while ($i <= 10) {
    //     $resultado = $numero * $i;
    //     echo "$numero x $i = $resultado <br>";
    //     $i++; //aquí sí incrementamos de 1 en 1
    // }
