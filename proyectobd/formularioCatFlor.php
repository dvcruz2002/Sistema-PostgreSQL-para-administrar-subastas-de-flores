<?php
// Conexión a la base de datos
$host = 'localhost';
$db = 'proyecto';
$user = 'postgres';
$pass = '12345678';
$port = '5432';

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$db";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    // Obtener el ID de la floristería desde la URL
    $idFloristeria = $_GET['id_floristeria'];

    // Obtener las flores disponibles en la floristería
    $sqlFloresDisponibles = 'SELECT * FROM "esquemasProyecto".obtener_flores_disponibles(:idFloristeria)';
    $stmtFloresDisponibles = $pdo->prepare($sqlFloresDisponibles);
    $stmtFloresDisponibles->execute([':idFloristeria' => $idFloristeria]);
    $floresDisponibles = $stmtFloresDisponibles->fetchAll();

    // Devolver los datos en formato JSON
    echo json_encode($floresDisponibles);
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
