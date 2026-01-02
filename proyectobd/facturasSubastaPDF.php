<?php
require 'vendor/autoload.php'; // Asegúrate de tener instalada la librería TCPDF

use TCPDF;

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

    // Obtener el número de factura desde la URL
    $numeroFactura = $_GET['numero'];

    // Obtener los datos de la factura
    $sqlFactura = 'SELECT * FROM "esquemasProyecto".obtener_datos_factura(:numeroFactura)';
    $stmtFactura = $pdo->prepare($sqlFactura);
    $stmtFactura->execute([':numeroFactura' => $numeroFactura]);
    $factura = $stmtFactura->fetch();

    // Obtener el nombre de la subastadora
    $sqlSubastadora = 'SELECT * FROM "esquemasProyecto".obtener_nombre_subastadora(:idSubastadora)';
    $stmtSubastadora = $pdo->prepare($sqlSubastadora);
    $stmtSubastadora->execute([':idSubastadora' => $factura['id_subastadora']]);
    $subastadora = $stmtSubastadora->fetch();

    // Obtener el nombre de la floristería
    $sqlFloristeria = 'SELECT * FROM "esquemasProyecto".obtener_nombre_floristeria(:idFloristeria)';
    $stmtFloristeria = $pdo->prepare($sqlFloristeria);
    $stmtFloristeria->execute([':idFloristeria' => $factura['id_floristeria']]);
    $floristeria = $stmtFloristeria->fetch();

    // Obtener los datos de los lotes asociados a la factura
    $sqlLotes = 'SELECT * FROM "esquemasProyecto".obtener_datos_lotes(:numeroFactura)';
    $stmtLotes = $pdo->prepare($sqlLotes);
    $stmtLotes->execute([':numeroFactura' => $numeroFactura]);
    $lotes = $stmtLotes->fetchAll();

    // calcular envio 
    $total = $factura['total_factura'];
    $x = $total / 1.1;
    $envio = $total - $x;

    // Crear el PDF
    $pdf = new TCPDF();
    $pdf->AddPage();
    $pdf->SetFont('helvetica', '', 12);

    // Encabezado
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', 'B', 30);
    $pdf->Cell(0, 10, 'FACTURA', 0, 0, 'L');
    $pdf->SetFont('helvetica', '', 30);
    $pdf->Cell(0, 10, $subastadora['nombre_subastadora'], 0, 1, 'R');
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', '', 11);
    $pdf->Cell(0, 5, 'Número de Factura: ', 0, 0, 'L');
    $pdf->Cell(0, 5, 'Fecha: ', 0, 1, 'R');
    $pdf->SetFont('helvetica', '', 11, '', true);
    $pdf->Cell(0, 5, $numeroFactura, 0, 0, 'L');
    $pdf->Cell(0, 5, $factura['fecha_emision'], 0, 1, 'R');
    $pdf->Ln(3);
    $pdf->SetFont('helvetica', '', 11);
    $pdf->Cell(0, 5, 'Razón Social: ', 0, 1, 'L');
    $pdf->SetFont('helvetica', '', 11, '', true);
    $pdf->Cell(0, 5, $floristeria['nombre_floristeria'], 0, 1, 'L');

    // Primer cuadro (Encabezado)
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->SetFillColor(230, 230, 230); // Establecer color de fondo gris claro
    $pdf->Cell(40, 10, 'Código', 1, 0, 'C', true); // Aplicar color de fondo
    $pdf->Cell(110, 10, 'Descripción', 1, 0, 'C', true); // Aplicar color de fondo
    $pdf->Cell(40, 10, 'Total (€)', 1, 0, 'C', true); // Aplicar color de fondo
    $pdf->Ln();
    $pdf->SetFont('helvetica', '', 12);

    // Segundo cuadro (Datos de la factura)
    $pdf->Ln(10);
    foreach ($lotes as $lote) {
        $descripcion = $lote['nombre_comun'];
        $pdf->Cell(40, 10, $lote['id_lote'], 1, 0, 'C');
        $pdf->Cell(110, 10, $descripcion, 1, 0, 'C');
        $pdf->Cell(40, 10, '€' . $lote['precio_final'], 1, 0, 'C');
        $pdf->Ln();
    }

    // Agregar fila de envío si aplica
    if ($factura['envio_factura'] === 'S') {
        $pdf->Cell(40, 10, '', 1, 0, 'C');
        $pdf->Cell(110, 10, 'Envío', 1, 0, 'C');
        $pdf->Cell(40, 10, '€' . number_format($envio, 2), 1, 0, 'C');
        $pdf->Ln();
    }

    // Tercer cuadro (Total)
    $pdf->Ln(10);
    $pdf->SetFont('helvetica', 'B', 12);
    $pdf->SetFillColor(230, 230, 230); // Establecer color de fondo gris claro
    $pdf->Cell(0, 10, 'Total a Pagar: €' . number_format($total, 2), 1, 1, 'R', true); // Aplicar color de fondo

    // Descargar el PDF
    $pdf->Output('factura_' . $numeroFactura . '.pdf', 'D');
} catch (PDOException $e) {
    echo 'Error: ' . $e->getMessage();
}
?>
