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

        // Llamar a la función mostrar_productores
        $sql = 'SELECT * FROM "esquemasProyecto".mostrar_productores()';
        $stmt = $pdo->query($sql);
        $resultados = $stmt->fetchAll();
    } catch (PDOException $e) {
        $resultados = ['error' => $e->getMessage()];
    }
?>
    <h1>Productores</h1>
    <div class="linkFormulario">
        <a href="formularioCatProdFront.php">Añadir una nueva flor</a>
    </div>
    <main class="contenedor seccion">
        <div class="contenedor catalogo-productores" id="tabla-datos"></div>
    </main>
    <script>
        // Aquí puedes procesar y mostrar los datos en tu front-end
        const data = <?php echo json_encode($resultados); ?>;
        const tablaDatos = document.getElementById('tabla-datos');
        tablaDatos.innerHTML = ''; // Limpiar el contenido antes de agregar nuevos datos
        data.forEach(fila => {
            const divFila = document.createElement('div');
            divFila.classList.add('prod');

            const h3Nombre = document.createElement('h3');
            h3Nombre.textContent = fila.nombre;

            const boton = document.createElement('a');
            boton.textContent = 'Ver más';
            boton.href = `detallesProductorFront.php?id=${fila.id_productor}`;
            boton.classList.add('boton-cat');

            divFila.appendChild(h3Nombre);
            divFila.appendChild(boton); // Añadir el botón al div
            tablaDatos.appendChild(divFila);
        });
    </script>
<?php
    incluirTemplate('footer');
?>
