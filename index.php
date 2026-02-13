<?php

/**
 * URL de la API de todos
 *
 * @var string
 */
$url = "https://jsonplaceholder.typicode.com/todos";

/**
 * Obtener los datos desde la API
 *
 * @var string $response Contenido JSON obtenido desde la API
 */
$response = file_get_contents($url);
/**
 * Convertir JSON a un array asociativo
 *
 * @var array $todos Array de todos decodificado desde JSON
 */
$todos = json_decode($response, true);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>API</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <div>
        <a href="users.php">Users</a>
    </div>
    <h1>Todos</h1>
    <div id="todo">
        <?php
        /**
         * Recorrer cada todo en el array $todos
         *
         * @param array $todo Cada elemento del array con la información del todo
         */
        foreach ($todos as $todo): ?>
            <div><?php 
            /**
             * Mostrar ID del todo
             * @var int
             */echo $todo['id']; ?></div>
            <div><?php 
            /**
             * Mostrar título del todo
             * @var string
             */
            echo $todo['title']; ?></div>
            <div><?php 
            /**
             * Mostrar ID del usuario asociado
             * @var int
             */
            echo $todo['userId']; ?></div>
            <div><?php 
            /**
             * Mostrar check si el todo está completado
             * @var bool
             */
            echo $todo['completed'] ? " ✅" : ""; ?></div>
        <?php endforeach; ?>
    </div>
</body>

</html>