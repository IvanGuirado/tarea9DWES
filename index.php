<?php
// URL de la API
$url = "https://api.openweathermap.org/data/3.0/onecall?lat={lat}&lon={lon}&exclude={part}&appid={API key}"; 

// Obtener los datos desde la API
$response = file_get_contents($url);

// Convertir JSON a array asociativo
$data = json_decode($response, true);

// Extraer la lista de usuarios
$users = $data['results'];
?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Weather API</title>
    <link rel="stylesheet" href="style.css">
    
</head>

<body>
    <h1>El tiempo</h1>

</body>

</html>