<?php
    require 'includes/funciones.php';
    incluirTemplate('header');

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

        // Obtener el ID del productor desde la URL
        $idProductor = $_GET['id'];

        // Llamar a la función obtener_nombre_comun_por_productor
        $sql = 'SELECT * FROM "esquemasProyecto".obtener_nombre_comun_por_productor(:idProductor)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':idProductor' => $idProductor]);
        $flores = $stmt->fetchAll();
    } catch (PDOException $e) {
        $flores = ['error' => $e->getMessage()];
    }
?>
    
    <div class="floresProductor contenedor">

    <h1>Flores del Productor</h1>
    
        <div id="flores-productor">
            <?php foreach ($flores as $flor): ?>
                <div class="flor">
                    <h3><?php echo $flor['nombre_comun']; ?></h3>
                    <a href="detallesFlorFront.php?idProductor=<?php echo $idProductor; ?>&nombreFlor=<?php echo $flor['nombre_comun']; ?>" class="boton-cat">Ver más</a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

<?php
    incluirTemplate('footer');
?>
