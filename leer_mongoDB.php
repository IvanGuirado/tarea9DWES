<?php

require 'vendor/autoload.php';



try {
    $conexion = new MongoDB\Client("mongodb://localhost:27017");
    $db = $conexion->libros;

    // --- CONSULTA 1: Todos los autores ---
    echo "<h2>Todos los autores</h2>";
    $autores = $db->autor->find();
    foreach ($autores as $autor) {
        var_dump($autor);
        
    }

    // --- CONSULTA 2: Filtrado por nombre (J. R. R.) ---
    echo "<h3>Autores JRR</h3>";
    $autores = $db->autor->find(['nombre' => 'J. R. R.']);
    foreach ($autores as $autor) {
        //var_dump($autor);
        
        // Convertimos el objeto MongoDB a un formato más amigable
        echo "<strong>Nombre:</strong> {$autor['nombre']} {$autor['apellidos']} <br>";
        echo "<strong>Nacionalidad:</strong> {$autor['nacionalidad']} <br>";
        echo "<hr>";

    }

    // --- CONSULTA 3: Buscar uno solo (Isaac) ---
    echo "<h3>Autor Isaac</h3>";
    $unAutor = $db->autor->findOne(['nombre' => 'Isaac']);

    var_dump($unAutor);

} catch (\Throwable $e) {
    echo "Error: " . $e->getMessage();
}