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

        // Obtener el ID del productor y el nombre de la flor desde la URL
        $idProductor = $_GET['idProductor'];
        $nombreFlor = $_GET['nombreFlor'];

        // Llamar a la función obtener_flor_por_productor
        $sql = 'SELECT * FROM "esquemasProyecto".obtener_flor_por_productor(:idProductor, :nombreFlor)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':idProductor' => $idProductor, ':nombreFlor' => $nombreFlor]);
        $flores = $stmt->fetchAll();

        // Verificar si se obtuvieron resultados
        if (empty($flores)) {
            $flores = ['error' => 'No se encontraron flores para los parámetros proporcionados.'];
        }
    } catch (PDOException $e) {
        $flores = ['error' => $e->getMessage()];
    }
?>
    <h1 id="titulo-flor">Catálogo</h1>
    <div class="contenedor">
        <div id="detalles-flor">
            <?php if (isset($flores['error'])): ?>
                <p><?php echo $flores['error']; ?></p>
            <?php else: ?>
                <?php foreach ($flores as $flor): ?>
                    <div class="flor">
                        <h3><?php echo $flor['nombre_flor']; ?></h3>
                        <a href="infoFlorProd.php?idProductor=<?php echo $idProductor; ?>&vbn=<?php echo $flor['vbn']; ?>" class="boton-cat">Ver más</a>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <script>
        // Obtener el nombre de la flor desde la URL
        const urlParams = new URLSearchParams(window.location.search);
        const nombreFlor = urlParams.get('nombreFlor');

        // Actualizar el contenido del h1 con el nombre de la flor
        document.getElementById('titulo-flor').textContent = `Catálogo de ${nombreFlor}`;

        // Mostrar en consola el ID del productor y el VBN
        const idProductor = <?php echo json_encode($idProductor); ?>;
        const flores = <?php echo json_encode($flores); ?>;
        console.log('ID del Productor:', idProductor);
        console.log('Flores:', flores);
    </script>
    
<?php
    incluirTemplate('footer');
?>
