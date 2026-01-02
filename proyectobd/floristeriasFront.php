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

        // Llamar a la función obtener_floristerias
        $sqlFloristerias = 'SELECT * FROM "esquemasProyecto".obtener_floristerias()';
        $stmtFloristerias = $pdo->query($sqlFloristerias);
        $floristerias = $stmtFloristerias->fetchAll();
    } catch (PDOException $e) {
        $error = $e->getMessage();
    }
?>
    <h1>Floristerias</h1>
    <div class="linkFormulario">
        <a href="formularioCatFlorFront.php">Añadir una nueva flor</a>
    </div>
    <div class="linkFormulario">
        <a href="formularioCatBouFront.php">Añadir un nuevo bouquet</a>
    </div>
    <main class="contenedor seccion">
        <div class="contenedor catalogo-productores" id="tabla-datos">
            <?php if (isset($floristerias)): ?>
                <?php foreach ($floristerias as $floristeria): ?>
                    <div class="prod">
                        <h3><?php echo $floristeria['nombre']; ?></h3>
                        <a href="detallesFloristeriaFront.php?id=<?php echo $floristeria['id_Floristeria']; ?>" class="boton-cat">Ver más</a>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>No se encontraron floristerías.</p>
            <?php endif; ?>
        </div>
    </main>

    <script>
        // Función para buscar floristerías por nombre
        function buscarFloristeria() {
            const input = document.getElementById('buscarFloristeria').value.toLowerCase();
            const floristerias = document.getElementsByClassName('prod');
            Array.from(floristerias).forEach(floristeria => {
                const nombre = floristeria.getElementsByTagName('h3')[0].textContent.toLowerCase();
                if (nombre.includes(input)) {
                    floristeria.style.display = '';
                } else {
                    floristeria.style.display = 'none';
                }
            });
        }
    </script>
    
<?php
    incluirTemplate('footer');
?>
