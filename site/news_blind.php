<?php


// Conexión a la base de datos
//Eventualmente podria estar fuera de este archivo, en un archivo de configuracion.
//Las credenciales de conectividad deberian almacenarse de manera cifrada en el archivo de conexion, con permisos de lectura y escritura unicamente 
//por la aplicacion y/o grupo de administradores del sitio.

//NO SE IMPLEMENTAN LO COMENTADO ANTERIORMENTE DADO QUE NO LE DA RELEVANCIA A LA PRUEBA DE CONCEPTO SQLi



$servername = "localhost";
$username = "root";
$password = "new_password";
$database = "practica";

$dbconnect = mysqli_connect($servername, $username, $password, $database);

if ($dbconnect->connect_error) {
    die("Database connection failed: " . $dbconnect->connect_error);
}

// Inicializar la variable de búsqueda
$searchTerm = '';

// Construir la consulta SQL solo si el campo de búsqueda tiene algún valor
if (isset($_GET['id']) && !empty($_GET['id'])) {

    $searchTerm = isset($_GET['id']) ? strtolower($_GET['id']) : '';
    #$searchTerm = mysqli_real_escape_string($dbconnect, $searchTerm);

    // Construir la consulta SQL
    //el limit parece ser que es uno de los principales actores que hace que no se puedan obtener los resultados en un ataque de sqli normal
    $searchQuery = "SELECT title, body, datetime FROM news WHERE id = $searchTerm LIMIT 0,1"; #LIMIT 0,1

    if (!empty($searchQuery)) {
        echo "<p>Valor de búsqueda: " . htmlspecialchars($searchQuery) . "</p>";
    }

    // Realizar la consulta SQL
    $query = mysqli_query($dbconnect, $searchQuery) or die(mysqli_error($dbconnect));

    // Verificar si la consulta trajo resultados
    $numRows = mysqli_num_rows($query);
    if ($numRows == 0) {
        echo "<p>No se encontraron resultados para la búsqueda.</p>";
    }
}

?>

<!-- Comienza codigo html 
Este codigo puede residir en el mismo archivo o ser un nuevo archivo en una etructura MVC dentro de un carpeta de vistas
De esta manera hariamos un codigo mas prolijo, evitando comdigo spaghetti,etc, etc-->

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
    <title>Practica</title>
</head>
<body>

<form method="get">
    <label for="id">Buscar por nombre:</label>
    <input type="text" name="id" id="id" />
    <input type="submit" value="Buscar" />
</form>

<?php

// Mostrar resultados solo si la consulta se ejecutó

// El if de afuera hace el control para que los valores sean correctos, existan respuestas pero no haya consultas de tipo union
//Son controles adicionales, pero en realidad quien permite y diferencia entre la inyeccion normal y la blind es el limit.

$forbiddenKeywords = ['insert', 'update', 'delete', 'version'];

if ($result !== true && !containsForbiddenKeywords($searchTerm, $forbiddenKeywords) && $numRows > 0) {
    if (isset($query)) {
        echo '<table border="1">
            <tr>
                <th>Tittle</th>
                <th>Body</th>
                <th>DateTIme</th>
            </tr>';

        while ($row = mysqli_fetch_array($query)) {
            echo
                "<tr>
                    <td>" . $row['title'] . "</td>
                    <td>" . $row['body'] . "</td>
                    <td>" . $row['datetime'] . "</td>
                </tr>\n";
        }

        echo '</table>';
    }
}

function containsForbiddenKeywords($searchQuery, $forbiddenKeywords) {
    foreach ($forbiddenKeywords as $keyword) {
        // Utilizamos stripos para buscar sin distinción entre mayúsculas y minúsculas
        if (stripos($searchQuery, $keyword) !== false) {
            return true; // La cadena de búsqueda contiene una palabra clave prohibida
        }
    }

    return false; // La cadena de búsqueda no contiene palabras clave prohibidas
}
?>
