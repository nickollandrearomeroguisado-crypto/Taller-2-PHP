<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Encuesta</title>
</head>
<body>

<?php
    //Recuperamos cuántos encuestados nos dijeron en el paso anterior
    $cantidad = $_POST['cantidad'];

    //Definimos las 10 preguntas de la encuesta (CAMBIA ESTO al tema que quieras)
    $preguntas = [
        "¿Qué tan satisfecho está con el servicio recibido?",
        "¿El tiempo de espera fue adecuado?",
        "¿El personal fue amable?",
        "¿Recomendaría este servicio a otra persona?",
        "¿El precio le pareció justo?",
        "¿La atención resolvió su problema?",
        "¿El lugar estaba limpio y ordenado?",
        "¿Volvería a usar este servicio?",
        "¿La comunicación fue clara?",
        "¿Qué tan probable es que regrese en el futuro?"
    ];
?>

    <h2>Encuesta de Satisfacción</h2>

    <form action="calcular_promedio.php" method="post">

        <?php
            //Ciclo FOR externo: se repite una vez por cada encuestado
            for ($persona = 1; $persona <= $cantidad; $persona++) {
                echo "<h3>Encuestado #$persona</h3>";

                // Ciclo FOR interno: genera las 10 preguntas para ESTA persona
                for ($p = 1; $p <= 10; $p++) {
                    echo "<p>" . $preguntas[$p - 1] . "</p>";

                    // El name incluye el número de persona y de pregunta
                    // para que cada respuesta sea única: respuesta_1_1, respuesta_1_2, etc.
                    echo "<select name='respuesta_" . $persona . "_" . $p . "'>";
                    echo "<option value='1'>1 - Muy en desacuerdo</option>";
                    echo "<option value='2'>2 - En desacuerdo</option>";
                    echo "<option value='3'>3 - Neutral</option>";
                    echo "<option value='4'>4 - De acuerdo</option>";
                    echo "<option value='5'>5 - Muy de acuerdo</option>";
                    echo "</select><br><br>";
                }

                echo "<hr>";
            }

            // Guardamos la cantidad de encuestados como campo oculto,
            //    para poder usarla en la siguiente página
            echo "<input type='hidden' name='cantidad' value='$cantidad'>";
        ?>

        <button type="submit">Calcular Promedio</button>
    </form>

</body>
</html>