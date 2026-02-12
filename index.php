<?php
// URL de la API
$url = "https://jsonplaceholder.typicode.com/todos";

// Obtener los datos desde la API
$response = file_get_contents($url);

// Convertir JSON a array asociativo
$todos = json_decode($response, true);

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Weather API</title>
    <link rel="stylesheet" href="style.css">

</head>

<body>
<div>
    <a href="users.php">Users</a>
</div>
    <h1>Todos</h1>
    <div id="todo">
        <?php foreach ($todos as $todo): ?>

            <div><?php echo $todo['id']; ?></div>
            <div><?php echo $todo['title']; ?></div>
            <div><?php echo $todo['userId']; ?></div>
            <div><?php echo $todo['completed'] ? " ✅" : ""; ?></div>
        <?php endforeach; ?>
    </div>
</body>

</html>