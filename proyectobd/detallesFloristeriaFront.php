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

        // Obtener el ID de la floristería desde la URL
        $idFloristeria = $_GET['id'];

        // Obtener los cortes de la floristería con puntaje
        $sqlCortesConPuntaje = 'SELECT * FROM "esquemasProyecto".obtener_cat_flor_por_promedios_floristeria(:id_floristeria)';
        $stmtCortesConPuntaje = $pdo->prepare($sqlCortesConPuntaje);
        $stmtCortesConPuntaje->execute([':id_floristeria' => $idFloristeria]);
        $cortesConPuntaje = $stmtCortesConPuntaje->fetchAll();

        // Obtener los cortes de la floristería sin puntaje
        $sqlCortesSinPuntaje = 'SELECT * FROM "esquemasProyecto".obtener_cat_flor_sin_promedio_floristeria(:id_floristeria)';
        $stmtCortesSinPuntaje = $pdo->prepare($sqlCortesSinPuntaje);
        $stmtCortesSinPuntaje->execute([':id_floristeria' => $idFloristeria]);
        $cortesSinPuntaje = $stmtCortesSinPuntaje->fetchAll();

        // Obtener los bouquets de la floristería usando la función
        $sqlBouquets = 'SELECT * FROM "esquemasProyecto".obtener_bouquets_por_floristeria(:id_floristeria)';
        $stmtBouquets = $pdo->prepare($sqlBouquets);
        $stmtBouquets->execute([':id_floristeria' => $idFloristeria]);
        $bouquets = $stmtBouquets->fetchAll();

        // Verificar si se obtuvieron los bouquets correctamente
        error_log('ID de la floristeria: ' . $idFloristeria);
        error_log('Bouquets obtenidos: ' . json_encode($bouquets));
    } catch (PDOException $e) {
        $error = $e->getMessage();
    }
?>
    
    <div class="detallesFloristeria contenedor">

    <h1>Detalles de la Floristería</h1>
    
        <div class="botones-cb">
            <button id="botonCortes" class="boton-cat">Cortes</button>
            <button id="botonBouquets" class="boton-cat">Bouquets</button>
        </div>

        <div id="contenido" class="catalogo-floristerias"></div>

        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Obtener el ID de la floristería desde la URL
                const urlParams = new URLSearchParams(window.location.search);
                const idFloristeria = urlParams.get('id');
                console.log('ID de la floristeria:', idFloristeria); // Agregar log para verificar el ID de la floristería

                // Función para mostrar los cortes con puntaje
                function mostrarCortesConPuntaje() {
                    const data = <?php echo json_encode($cortesConPuntaje); ?>;
                    console.log('Datos de cortes con puntaje:', data); // Agregar log para verificar los datos
                    const contenido = document.getElementById('contenido');
                    contenido.innerHTML = ''; // Limpiar el contenido antes de agregar nuevos datos
                    const nombresUnicos = new Set();
                    data.forEach(flor => {
                        if (!nombresUnicos.has(flor.nombre_comun)) {
                            nombresUnicos.add(flor.nombre_comun);
                            const divFlor = document.createElement('div');
                            divFlor.classList.add('flor');

                            const h3Nombre = document.createElement('h3');
                            h3Nombre.textContent = flor.nombre_comun;

                            const pPromedio = document.createElement('p');
                            pPromedio.textContent = 'Promedio: ' + flor.average_promedio;

                            const boton = document.createElement('a');
                            boton.textContent = 'Ver más';
                            boton.href = `detallesFlorFlorisFront.php?idFloristeria=${idFloristeria}&nombreFlor=${flor.nombre_comun}`;
                            boton.classList.add('boton-cat');

                            divFlor.appendChild(h3Nombre);
                            divFlor.appendChild(pPromedio);
                            divFlor.appendChild(boton); // Añadir el botón al div
                            contenido.appendChild(divFlor);
                        }
                    });
                }

                // Función para mostrar los cortes sin puntaje
                function mostrarCortesSinPuntaje() {
                    const data = <?php echo json_encode($cortesSinPuntaje); ?>;
                    console.log('Datos de cortes sin puntaje:', data); // Agregar log para verificar los datos
                    const contenido = document.getElementById('contenido');
                    const nombresUnicos = new Set();
                    data.forEach(flor => {
                        if (!nombresUnicos.has(flor.nombre_comun)) {
                            nombresUnicos.add(flor.nombre_comun);
                            const divFlor = document.createElement('div');
                            divFlor.classList.add('flor');

                            const h3Nombre = document.createElement('h3');
                            h3Nombre.textContent = flor.nombre_comun;

                            const boton = document.createElement('a');
                            boton.textContent = 'Ver más';
                            boton.href = `detallesFlorFlorisFront.php?idFloristeria=${idFloristeria}&nombreFlor=${flor.nombre_comun}`;
                            boton.classList.add('boton-cat');

                            divFlor.appendChild(h3Nombre);
                            divFlor.appendChild(boton); // Añadir el botón al div
                            contenido.appendChild(divFlor);
                        }
                    });
                }

                // Función para mostrar los bouquets
                function mostrarBouquets() {
                    const data = <?php echo json_encode($bouquets); ?>;
                    console.log('Salida de la función obtener_bouquets_por_floristeria:', data); // Agregar log para verificar la salida de la función
                    const contenido = document.getElementById('contenido');
                    contenido.innerHTML = ''; // Limpiar el contenido antes de agregar nuevos datos
                    const nombresUnicos = new Set();
                    data.forEach(bouquet => {
                        if (!nombresUnicos.has(bouquet.nombre_bouquet)) {
                            nombresUnicos.add(bouquet.nombre_bouquet);
                            const divBouquet = document.createElement('div');
                            divBouquet.classList.add('bouquet');

                            const h3Nombre = document.createElement('h3');
                            h3Nombre.textContent = bouquet.nombre_bouquet;

                            const boton = document.createElement('a');
                            boton.textContent = 'Ver más';
                            boton.href = `detallesBouquetFront.php?idFloristeria=${idFloristeria}&descripcion=${bouquet.nombre_bouquet}`;
                            boton.classList.add('boton-cat');

                            divBouquet.appendChild(h3Nombre);
                            divBouquet.appendChild(boton); // Añadir el botón al div
                            contenido.appendChild(divBouquet);
                        }
                    });
                }

                // Asignar eventos a los botones
                const botonCortes = document.getElementById('botonCortes');
                const botonBouquets = document.getElementById('botonBouquets');

                if (botonCortes) {
                    botonCortes.addEventListener('click', function() {
                        mostrarCortesConPuntaje();
                        mostrarCortesSinPuntaje();
                    });
                } else {
                    console.error('El botón de cortes no se encontró en el DOM.');
                }

                if (botonBouquets) {
                    botonBouquets.addEventListener('click', mostrarBouquets);
                } else {
                    console.error('El botón de bouquets no se encontró en el DOM.');
                }
            });
        </script>
    </div>

<?php
    incluirTemplate('footer');
?>
