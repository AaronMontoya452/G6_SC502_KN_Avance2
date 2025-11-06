<?php

session_start();

if($_SERVER["REQUEST_METHOD"] === "POST" ){ 
    $titulo = isset($_POST['titulo']) ? trim($_POST['titulo']) : '';
    $nombreautor = isset($_POST['nombreautor']) ? trim($_POST['nombreautor']) : '';
    $seccion = isset($_POST['seccion']) ? trim($_POST['seccion']) : '';
    
    if($titulo && $nombreAutor && $seccion){

        if(!isset($_SESSION['publicacion'])){
            $_SESSION['publicacion'] = [];
        }

        $_SESSION('publicacion')[] = [
            'titulo' => $titulo,
            'nombreAutor' => $nombreAutor,
            'seccion' => $seccion
        ]

    }
}

header('Location: index.html');

exit;





?>