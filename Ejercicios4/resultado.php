<?php

if (isset($_POST['enviar'])) {
    $nombre = $_POST['nombre'];
    
    $usuarios = [
        "Fabio" => "Instructor",
        "Nickoll" => "Aprendiz"
    ];

    $resultado = false;

    foreach($usuarios as $nombreRegistrado => $rol) {
        if(strcasecmp($nombre, $nombreRegistrado) == 0) {
            echo "Hola $rol $nombre";
            $resultado = true;
        }
    }

    if(!$resultado) {
        echo "Hola $nombre";
    }
} 

