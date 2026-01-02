<?php
    require 'includes/funciones.php';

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

        // Obtener las flores disponibles de la floristería seleccionada
        if (isset($_GET['id_floristeria']) && !empty($_GET['id_floristeria'])) {
            header('Content-Type: application/json');
            $idFloristeria = $_GET['id_floristeria'];
            $sqlFloresDisponibles = 'SELECT * FROM "esquemasProyecto".obtener_flor_por_floristeria(:id_floristeria)';
            $stmtFloresDisponibles = $pdo->prepare($sqlFloresDisponibles);
            $stmtFloresDisponibles->execute([':id_floristeria' => $idFloristeria]);
            $floresDisponibles = $stmtFloresDisponibles->fetchAll();
            echo json_encode($floresDisponibles);
            exit();
        }

        // Obtener las floristerías
        $sqlFloristerias = 'SELECT * FROM "esquemasProyecto".obtener_floristerias_devolver_id()';
        $stmtFloristerias = $pdo->query($sqlFloristerias);
        $floristerias = $stmtFloristerias->fetchAll();
    } catch (PDOException $e) {
        echo json_encode(['error' => $e->getMessage()]);
        exit();
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        try {
            // Obtener datos del formulario
            $cantidadBouquet = $_POST['cantidadBouquet'];
            $talloTamano = $_POST['talloTamaño']; // Cambiar el nombre del parámetro aquí
            $descripcion = $_POST['descripcion'];
            $floristeria = $_POST['floristeria'];
            $florDisponible = $_POST['florDisponible'];

            // Llamar al procedimiento almacenado para insertar los datos del bouquet
            $sql = 'CALL "esquemasProyecto".insertar_detalles_Bouquets(:cantidadBouquet, :talloTamano, :descripcion, :floristeria, :florDisponible)';
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':cantidadBouquet' => $cantidadBouquet,
                ':talloTamano' => $talloTamano, // Cambiar el nombre del parámetro aquí
                ':descripcion' => $descripcion,
                ':floristeria' => $floristeria,
                ':florDisponible' => $florDisponible
            ]);

            // Redirigir al formulario con un mensaje de éxito
            echo "<script>
                    alert('¡Bouquet añadido correctamente!');
                    window.location.href = 'formularioCatBouFront.php?success=1';
                  </script>";
            exit();
        } catch (PDOException $e) {
            echo 'Error: ' . $e->getMessage();
        }
    }
?>

<?php
    incluirTemplate('header');
?>

<div class="contenedor">

    <h1>Añadir nuevo bouquet</h1>
    <div class="formulario">
        <form action="formularioCatBouFront.php" method="post">
            <label for="cantidadBouquet">Cantidad de flores:</label>
            <input type="number" id="cantidadBouquet" name="cantidadBouquet" required><br>

            <label for="talloTamaño">Tamaño del Tallo (cm):</label>
            <input type="number" id="talloTamaño" name="talloTamaño"><br>

            <label for="descripcion">Descripción:</label>
            <input type="text" id="descripcion" name="descripcion"><br>

            <label for="floristeria">Floristería:</label>
            <select id="floristeria" name="floristeria" required>
            <option value="">Seleccione una floristeria</option>
                <?php foreach ($floristerias as $floristeria): ?>
                    <option value="<?php echo $floristeria['id']; ?>"><?php echo $floristeria['nombre']; ?></option>
                <?php endforeach; ?>
            </select><br>

            <label for="florDisponible">Flor Disponible:</label>
            <select id="florDisponible" name="florDisponible" required>
            <option value="">Seleccione una flor</option>
                <!-- Las opciones se llenarán dinámicamente con JavaScript -->
            </select><br>

            <input type="submit" value="Añadir" class="boton-form">
        </form>

    </div>
    

    <script>
    document.getElementById('floristeria').addEventListener('change', function() {
        var floristeriaId = this.value;
        console.log('ID de la floristería seleccionada:', floristeriaId);
        if (floristeriaId) {
            fetch('formularioCatBouFront.php?id_floristeria=' + floristeriaId)
                .then(response => response.json())
                .then(data => {
                    if (Array.isArray(data)) {
                        var florDisponibleSelect = document.getElementById('florDisponible');
                        florDisponibleSelect.innerHTML = '';
                        data.forEach(flor => {
                            var option = document.createElement('option');
                            option.value = flor.codigo;
                            option.textContent = flor.nombre_catalogo;
                            florDisponibleSelect.appendChild(option);
                        });
                    } else {
                        console.error('Error:', data.error);
                    }
                })
                .catch(error => console.error('Error:', error));
        }
    });
    </script>

</div>

<?php
    incluirTemplate('footer');
?>
