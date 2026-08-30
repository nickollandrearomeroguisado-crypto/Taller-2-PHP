<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Resultado de la Encuesta</title>
</head>
<body>

<h2>Resultados</h2>

<?php
    $cantidad = $_POST['cantidad'];

    // OPCIÓN A: Promedio de UNA pregunta específica (ej: pregunta 1)
    $preguntaAAnalizar = 1; //cambia este número si quieres otra pregunta
    $sumaPregunta1 = 0;

    for ($persona = 1; $persona <= $cantidad; $persona++) {
    //     Recuperamos la respuesta de esa persona a la pregunta elegida
        $respuesta = $_POST['respuesta_' . $persona . '_' . $preguntaAAnalizar];
        $sumaPregunta1 += $respuesta; //vamos sumando
    }

    $promedioPregunta1 = $sumaPregunta1 / $cantidad;

    echo "<h3>Promedio de la Pregunta $preguntaAAnalizar: " . round($promedioPregunta1, 2) . "</h3>";

    
    // OPCIÓN B: Promedio GENERAL de toda la encuesta (las 10 preguntas, todos los encuestados)

    $sumaTotal = 0;
    $totalRespuestas = 0;

    for ($persona = 1; $persona <= $cantidad; $persona++) {
        for ($p = 1; $p <= 10; $p++) {
            $respuesta = $_POST['respuesta_' . $persona . '_' . $p];
            $sumaTotal += $respuesta;
            $totalRespuestas++; //contamos cuántas respuestas llevamos en total
        }
    }

    $promedioGeneral = $sumaTotal / $totalRespuestas;

    echo "<h3>Promedio general de toda la encuesta: " . round($promedioGeneral, 2) . "</h3>";
?>

</body>
</html>