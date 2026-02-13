<?php

/**
 * URL de la API de users
 *
 * @var string
 */
$url = "https://jsonplaceholder.typicode.com/users";

/**
 * Obtener los datos desde la API
 *
 * @var string $response Contenido JSON obtenido desde la API
 */
$response = file_get_contents($url);
/**
 * Convertir JSON a un array asociativo
 *
 * @var array $users Array de todos decodificado desde JSON
 */
$users = json_decode($response, true);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title></title>
    <link rel="stylesheet" href="style.css">

</head>

<body>
    <div>
        <a href="index.php">Todos</a>
    </div>
    <h1>Users</h1>
    <div id="users">
        <?php
        /**
         * Recorrer cada todo en el array $users
         *
         * @param array $user Cada elemento del array con la información del user
         */
        foreach ($users as $user): ?>
            <div><?php
                    /**
                     * ID del usuario
                     * @var int
                     */
                    echo $user['id']; ?></div>
            <div><?php
                    /**
                     * Nombre completo del usuario
                     * @var string
                     */
                    echo $user['name']; ?></div>
            <div><?php
                    /**
                     * Nombre de usuario
                     * @var string
                     */
                    echo $user['username']; ?></div>
            <div><?php
                    /**
                     * Email del usuario
                     * @var string
                     */
                    echo $user['email']; ?></div>
        <?php endforeach; ?>
    </div>
</body>

</html>