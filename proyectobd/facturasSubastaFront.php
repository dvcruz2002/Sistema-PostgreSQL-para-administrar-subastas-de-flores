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

        // Llamar a la función mostrar_facturas
        $sql = 'SELECT * FROM "esquemasProyecto".mostrar_facturas()';
        $stmt = $pdo->query($sql);
        $facturas = $stmt->fetchAll();
    } catch (PDOException $e) {
        $error = $e->getMessage();
    }
?>
    <div class="contenedor">
    <h1>Facturas de Subastas</h1>

        <div class="factura">
            <div class="filtro">
                <label for="buscarCliente">Buscar por nombre del cliente:</label> <br>
                <input type="text" id="buscarCliente" name="buscarCliente" onkeyup="buscarCliente()">
            </div>
            <table id="tabla-facturas" class="tabla-factura">
                <thead>
                    <tr>
                        <th>Fecha de Emisión</th>
                        <th>Número de Factura</th>
                        <th>Cliente</th>
                        <th>Envío</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody id="facturas">
                    <?php if (isset($facturas)): ?>
                        <?php foreach ($facturas as $factura): ?>
                            <tr>
                                <td><?php echo $factura['fecha_emision']; ?></td>
                                <td><a href="facturasSubastaPDF.php?numero=<?php echo $factura['numero_factura']; ?>"><?php echo $factura['numero_factura']; ?></a></td>
                                <td><?php echo $factura['nombre_floristeria']; ?></td>
                                <td><?php echo $factura['envio'] === 'S' ? 'Sí' : 'No'; ?></td>
                                <td>€<?php echo $factura['total']; ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5">No se encontraron facturas.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        
    </div>

    <script>
        // Función para buscar facturas por nombre de cliente
        function buscarCliente() {
            const input = document.getElementById('buscarCliente').value.toLowerCase();
            const facturas = document.getElementsByTagName('tr');
            Array.from(facturas).forEach((factura, index) => {
                if (index === 0) return; // Saltar el encabezado
                const cliente = factura.getElementsByTagName('td')[2].textContent.toLowerCase();
                if (cliente.includes(input)) {
                    factura.style.display = '';
                } else {
                    factura.style.display = 'none';
                }
            });
        }
    </script>
    
<?php
    incluirTemplate('footer');
?>
