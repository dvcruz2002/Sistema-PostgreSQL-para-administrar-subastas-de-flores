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

        // Obtener las floristerías
        $sqlFloristerias = 'SELECT * FROM "esquemasProyecto".obtener_floristerias_devolver_id()';
        $stmtFloristerias = $pdo->query($sqlFloristerias);
        $floristerias = $stmtFloristerias->fetchAll();

        // Obtener los colores
        $sqlColores = 'SELECT * FROM "esquemasProyecto".obtener_colores_devolver_id()';
        $stmtColores = $pdo->query($sqlColores);
        $colores = $stmtColores->fetchAll();

        // Obtener las flores de corte
        $sqlFloresCorte = 'SELECT * FROM "esquemasProyecto".obtener_flores_corte_devolver_id()';
        $stmtFloresCorte = $pdo->query($sqlFloresCorte);
        $floresCorte = $stmtFloresCorte->fetchAll();
    } catch (PDOException $e) {
        echo 'Error: ' . $e->getMessage();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            // Obtener datos del formulario
            $nombrePropio = $_POST['nombrePropio'];
            $descripcion = $_POST['descripcion'];
            $floristeria = $_POST['floristeria'];
            $color = $_POST['color'];
            $florCorte = $_POST['florCorte'];
            $precioUnitario = $_POST['precioUnitario'];
            $tamanoTallo = $_POST['tamañoTallo'];

            // Insertar en catalogos_Floristerias
            $sql = 'CALL "esquemasProyecto".insertar_catalogos_Floristerias(:nombrePropio, :descripcion, :floristeria, :color, :florCorte)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':nombrePropio' => $nombrePropio,
                ':descripcion' => $descripcion,
                ':floristeria' => $floristeria,
                ':color' => $color,
                ':florCorte' => $florCorte
            ]);

            // Obtener el código de la flor recién insertada
            $codigoCatFlor = $pdo->lastInsertId('"esquemasProyecto".codigo_cat_flor');

            // Insertar en historicos_Precios_Cat_Floristerias
            $sql = 'CALL "esquemasProyecto".insertar_historicos_Precios_Cat_Floristerias(:fechaInicio, :precioUnitario, :fechaFinal, :tamanoTallo, :codigoCatFlor, :floristeria)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':fechaInicio' => date('Y-m-d'),
                ':precioUnitario' => $precioUnitario,
                ':fechaFinal' => null,
                ':tamanoTallo' => $tamanoTallo,
                ':codigoCatFlor' => $codigoCatFlor,
                ':floristeria' => $floristeria
            ]);

            // Redirigir al formulario con un mensaje de éxito
            echo "<script>
                    alert('¡Flor añadida correctamente!');
                    window.location.href = 'formularioCatFlorFront.php?success=1';
                  </script>";
            exit();
        } catch (PDOException $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }
?>

<div class="contenedor">
    <h1>Añadir nueva flor</h1>

    <div class="formulario">

        <form action="formularioCatFlorFront.php" method="post">
            <label for="nombrePropio">Nombre Propio:</label>
            <input type="text" id="nombrePropio" name="nombrePropio" required><br>

            <label for="descripcion">Descripción:</label>
            <input type="text" id="descripcion" name="descripcion"><br>

            <label for="floristeria">Floristería:</label>
            <select id="floristeria" name="floristeria" required>
            <option value="">Seleccione una floristeria</option>
                <?php foreach ($floristerias as $floristeria): ?>
                    <option value="<?php echo $floristeria['id']; ?>"><?php echo $floristeria['nombre']; ?></option>
                <?php endforeach; ?>
            </select><br>

            <label for="color">Color:</label>
            <select id="color" name="color" required>
            <option value="">Seleccione un color</option>
                <?php foreach ($colores as $color): ?>
                    <option value="<?php echo $color['id']; ?>"><?php echo $color['nombre']; ?></option>
                <?php endforeach; ?>
            </select><br>

            <label for="florCorte">Flor de Corte:</label>
            <select id="florCorte" name="florCorte" required>
            <option value="">Seleccione una flor</option>
                <?php foreach ($floresCorte as $florCorte): ?>
                    <option value="<?php echo $florCorte['id']; ?>"><?php echo $florCorte['nombre']; ?></option>
                <?php endforeach; ?>
            </select><br>

            <label for="precioUnitario">Precio Unitario:</label>
            <input type="number" id="precioUnitario" name="precioUnitario" step="0.01" required><br>

            <label for="tamañoTallo">Tamaño del Tallo (cm):</label>
            <input type="number" id="tamañoTallo" name="tamañoTallo" required><br>

            <input type="submit" value="Añadir" class="boton-form centrado">
        </form>

     </div>

</div>

<?php
    incluirTemplate('footer');
?>
