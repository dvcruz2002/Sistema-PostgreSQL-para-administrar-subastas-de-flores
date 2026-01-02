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

        // Obtener el ID del productor y el VBN desde la URL
        $idProductor = $_GET['idProductor'];
        $vbn = $_GET['vbn'];

        // Llamar a la función obtener_detalles_flor_por_vbn para obtener los detalles de la flor
        $sql = 'SELECT * FROM "esquemasProyecto".obtener_detalles_flor_por_vbn(:vbn)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':vbn' => $vbn]);
        $detallesFlor = $stmt->fetch();

        // Verificar si se obtuvieron resultados
        if (!$detallesFlor) {
            $detallesFlor = ['error' => 'No se encontró la flor para los parámetros proporcionados.'];
        }
    } catch (PDOException $e) {
        $detallesFlor = ['error' => $e->getMessage()];
    }
?>
    <h1>Información de la Flor</h1>
    <div class="contenedor">
        <div id="info-flor">
            <?php if (isset($detallesFlor['error'])): ?>
                <p><?php echo $detallesFlor['error']; ?></p>
            <?php else: ?>
                <h3><?php echo $detallesFlor['nombre_flor']; ?></h3>
                <p>Nombre común: <?php echo $detallesFlor['nombre_comun']; ?></p>
                <p>VBN: <?php echo $vbn; ?></p>
                <p>Género y Especie: <?php echo $detallesFlor['genero_especie']; ?></p>
                <p>Temperatura: <?php echo $detallesFlor['temperatura']; ?></p>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Mostrar en consola el VBN
        const vbn = <?php echo json_encode($vbn); ?>;
        console.log('VBN:', vbn);
    </script>
    
<?php
    incluirTemplate('footer');
?>
