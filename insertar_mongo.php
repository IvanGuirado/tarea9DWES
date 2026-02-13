<?php

require 'vendor/autoload.php';

try {
    $conexion = new MongoDB\Client("mongodb://localhost:27017");
    $db = $conexion->libros;
    $resultado = $db->autor->insertOne([ 'nombre' => 'J. R. R.', 'apellidos' => 'Tolkien'
        , 'nacionalidad' => 'Inglaterra', 'fecha_nacimiento' => '01/09/1975' ] );

    echo "Id del autor: " . $resultado->getInsertedId() . "<br>";

    $resultado = $db->autor->insertMany([['nombre' => 'Isaac', 'apellidos' => 'Asimov',
        'nacionalidad' => 'Rusia', 'fecha_fallecimiento' => '06/04/1992'],
        ['nombre' => 'Dan', 'apellidos' => 'Simmons', 'nacionalidad' => 'Americana'
        , 'biografia' => 'Dan Simmons suele cultivar los géneros de ciencia ficción, fantasía y terror, a veces mezclados en la misma obra.']]);

    echo "Documentos insertados: " . $resultado->getInsertedCount() . "<br>";
    print_r($resultado->getInsertedIds());

} catch (Exception $exc) {
    print$exc->getMessage();;
}