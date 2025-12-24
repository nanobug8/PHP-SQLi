<?php
// Conexión a la base de datos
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
if (isset($_GET['search']) && !empty($_GET['search'])) {
    // Advertencia: Esto puede ser vulnerable a ataques de inyección de SQL   -> mysqli_real_escape_string
    $searchTerm = $_GET['search'];
    $searchQuery = "SELECT title, body, datatime FROM news WHERE title = $searchTerm"; #LIMIT 0,1

    if (!empty($searchQuery)) {
    echo "<p>Valor de búsqueda: " . htmlspecialchars($searchQuery) . "</p>";
}
    $query = mysqli_query($dbconnect, $searchQuery) or die(mysqli_error($dbconnect));
}





?>

<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
<head>
    <title>Practica</title>
</head>
<body>

<!-- Formulario de búsqueda -->
<form method="get">
    <label for="search">Buscar por nombre:</label>
    <input type="text" name="search" id="search" />
    <input type="submit" value="Buscar" />
</form>

<?php



// Mostrar resultados solo si la consulta se ejecutó

//el if de afuera hace el control para que los valores sean correctos, existan respuestas pero no haya consultas de tipo union

$forbiddenKeywords = ['union', 'select', 'insert', 'update', 'delete', 'from', 'where'];




if ($result !== true && !containsForbiddenKeywords($searchTerm, $forbiddenKeywords))  { // && count($result) > 0 

    if (isset($query)) {
        echo '<!-- Mostrar resultados -->
        <table border="1">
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
                    <td>" . $row['datatime'] . "</td>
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

</body>
</html>

