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

        // Llamar a la función obtener_flores
        $sqlFlores = 'SELECT * FROM "esquemasProyecto".obtener_flores_devolver_id()';
        $stmtFlores = $pdo->query($sqlFlores);
        $flores = $stmtFlores->fetchAll();

        // Llamar a la función obtener_productores
        $sqlProductores = 'SELECT * FROM "esquemasProyecto".obtener_productores_devolver_id()';
        $stmtProductores = $pdo->query($sqlProductores);
        $productores = $stmtProductores->fetchAll();
    } catch (PDOException $e) {
        $error = $e->getMessage();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            // Obtener datos del formulario
            $vbn = $_POST['vbn'];
            $nombreFlor = $_POST['nombreFlor'];
            $idFlorCorte = $_POST['idFlorCorte'];
            $idProductor = $_POST['idProductor'];

            // Validar que todos los campos estén completos
            if (empty($vbn) || empty($nombreFlor) || empty($idFlorCorte) || empty($idProductor)) {
                throw new Exception('Todos los campos son obligatorios.');
            }

            // Llamar al procedimiento almacenado para insertar los datos
            $sql = 'CALL "esquemasProyecto".insertar_catalogos_Productores(:vbn, :nombreFlor, :idFlorCorte, :idProductor)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':vbn' => $vbn,
                ':nombreFlor' => $nombreFlor,
                ':idFlorCorte' => $idFlorCorte,
                ':idProductor' => $idProductor
            ]);

            // Redirigir al formulario con un mensaje de alerta
            echo "<script>
                    alert('¡Flor añadida correctamente!');
                    window.location.href = 'formularioCatProdFront.php?success=1';
                  </script>";
            exit();
        } catch (Exception $e) {
            $error = $e->getMessage();
        } catch (PDOException $e) {
            $error = $e->getMessage();
        }
    }
?>
    <div class="contenedor">
        <h1>Añadir nueva flor</h1>

        <div class="formulario">

            <form id="formularioFlores" action="formularioCatProdFront.php" method="POST">
                <label for="vbn">VBN (numérico):</label>
                <input type="number" id="vbn" name="vbn" required><br>

                <label for="nombreFlor">Nombre de la Flor:</label>
                <input type="text" id="nombreFlor" name="nombreFlor" required><br>

                <label for="idFlorCorte">Flor Corte:</label>
                <select id="idFlorCorte" name="idFlorCorte" required>
                    <option value="">Seleccione una flor</option>
                    <?php foreach ($flores as $flor): ?>
                        <option value="<?php echo $flor['id']; ?>"><?php echo $flor['nombre']; ?></option>
                    <?php endforeach; ?>
                </select><br>

                <label for="idProductor">Productor:</label>
                <select id="idProductor" name="idProductor" required>
                    <option value="">Seleccione un productor</option>
                    <?php foreach ($productores as $productor): ?>
                        <option value="<?php echo $productor['id']; ?>"><?php echo $productor['nombre']; ?></option>
                    <?php endforeach; ?>
                </select><br>

                <input type="submit" value="Añadir" class="boton-form">
            </form>

        </div>

        
    </div>

<?php
    incluirTemplate('footer');
?>
