<?php
$host = 'localhost';
$port = '8889'; // Puerto por defecto de MySQL en MAMP
$dbname = 'omnistock';
$username = 'root'; // Usuario por defecto de MAMP
$password = 'root'; // Contraseña por defecto de MAMP

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$dbname;charset=utf8", $username, $password);
    // Configurar PDO para que lance excepciones en caso de error
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Configurar el modo de fetch por defecto a arreglo asociativo
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
?>
