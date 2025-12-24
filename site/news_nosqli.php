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

$dbconnect->set_charset("utf8mb4");

// Inicializar la variable de búsqueda
$searchTerm = '';

// Construir la consulta SQL solo si el campo de búsqueda tiene algún valor
if (isset($_GET['id']) && !empty($_GET['id'])) {
    // una forma de prevenir ataques de inyección de SQL escapando los caracteres y simbolos -> mysqli_real_escape_string
    $searchTerm = isset($_GET['id']) ? strtolower($_GET['id']) : '';
    $searchTerm = mysqli_real_escape_string($dbconnect, $searchTerm);

    // Parametrizar la consulta -> Manera de evitar inyecciones
    $stmt = $dbconnect->prepare("SELECT title, body, datetime FROM news WHERE id = ?");
    $stmt->bind_param("s", $searchTerm);
    $stmt->execute();

    // Verificar si la consulta trajo resultados
    $stmt->store_result(); // Almacena los resultados para poder obtener el número de filas
    $numRows = $stmt->num_rows;
    if ($numRows == 0) {
        echo "<p>No se encontraron resultados para la búsqueda.</p>";
    }
}

// Mostrar resultados solo si la consulta se ejecutó


// El if de afuera hace el control para que los valores sean correctos, existan respuestas pero no haya consultas de tipo union
//Son controles adicionales, pero en realidad quien permite y diferencia entre la inyeccion normal y la blind es el limit.
$forbiddenKeywords = ['union', 'insert', 'update', 'delete','version'];

if ($numRows > 0 && !containsForbiddenKeywords($searchTerm, $forbiddenKeywords)) {
    if (isset($stmt)) {
        echo '<table border="1">
            <tr>
                <th>Tittle</th>
                <th>Body</th>
                <th>DateTIme</th>
            </tr>';

        // Vincular variables a las columnas del resultado
        $stmt->bind_result($title, $body, $datetime);

        while ($stmt->fetch()) {
            echo
                "<tr>
                    <td>" . $title . "</td>
                    <td>" . $body . "</td>
                    <td>" . $datetime . "</td>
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
