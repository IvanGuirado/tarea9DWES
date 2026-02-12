<?php
// URL de la API
$url = "https://jsonplaceholder.typicode.com/users";

// Obtener los datos desde la API
$response = file_get_contents($url);

// Convertir JSON a array asociativo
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
        <?php foreach ($users as $user): ?>

            <div><?php echo $user['id']; ?></div>
            <div><?php echo $user['name']; ?></div>
            <div><?php echo $user['username']; ?></div>
            <div><?php echo $user['email'];?></div>
        <?php endforeach; ?>
    </div>
</body>

</html>