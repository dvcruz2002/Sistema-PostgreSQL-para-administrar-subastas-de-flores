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

        // Obtener el ID de la floristería y el nombre de la flor desde la URL
        $idFloristeria = $_GET['idFloristeria'];
        $nombreFlor = $_GET['nombreFlor'];

        // Verificar si los parámetros se obtuvieron correctamente
        error_log('ID de la Floristería: ' . $idFloristeria);
        error_log('Nombre de la Flor: ' . $nombreFlor);

        // Obtener todas las flores de esa especie en la floristería
        $sqlFloresEspecie = 'SELECT * FROM "esquemasProyecto".obtener_flores_por_especie(:id_floristeria, :nombre_comun_flor)';
        $stmtFloresEspecie = $pdo->prepare($sqlFloresEspecie);
        $stmtFloresEspecie->execute([':id_floristeria' => $idFloristeria, ':nombre_comun_flor' => $nombreFlor]);
        $floresEspecie = $stmtFloresEspecie->fetchAll();
    } catch (PDOException $e) {
        $error = $e->getMessage();
    }
?>
    
    <div class="detallesFlor contenedor">

    <h1>Detalles de la Flor</h1>
    
        <div id="flores-especie"></div>

        <script>
            // Obtener el ID de la floristería y el nombre de la flor desde la URL
            const urlParams = new URLSearchParams(window.location.search);
            const idFloristeria = urlParams.get('idFloristeria');
            const nombreFlor = urlParams.get('nombreFlor');

            // Verificar si los parámetros se obtuvieron correctamente
            console.log('ID de la Floristería:', idFloristeria);
            console.log('Nombre de la Flor:', nombreFlor);

            // Obtener los datos de las flores de esa especie en la floristería
            const data = <?php echo json_encode($floresEspecie); ?>;
            console.log('Datos de flores de la especie:', data); // Agregar log para verificar los datos
            const floresEspecie = document.getElementById('flores-especie');
            floresEspecie.innerHTML = ''; // Limpiar el contenido antes de agregar nuevos datos
            data.forEach(flor => {
                const divFlor = document.createElement('div');
                divFlor.classList.add('flor');

                const h3Nombre = document.createElement('h3');
                h3Nombre.textContent = flor.nombre_flor;

                const boton = document.createElement('a');
                boton.textContent = 'Ver más';
                boton.href = `detallesFlorFlorisFront.php?idFloristeria=${idFloristeria}&nombreFlor=${flor.nombre_flor}`;
                boton.classList.add('boton-cat');

                divFlor.appendChild(h3Nombre);
                divFlor.appendChild(boton); // Añadir el botón al div
                floresEspecie.appendChild(divFlor);
            });
        </script>
    </div>

<?php
    incluirTemplate('footer');
?>
