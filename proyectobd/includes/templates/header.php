<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proyecto</title>
    <link rel="stylesheet" href="build/css/app.css">
</head>
<body>
    <header class="header <?php echo $inicio ? 'inicio' : ''; ?>">
        <div class="barra contenedor">
            <a href="/">
                <img src="build/img/logoF.svg" alt="logotipo">
            </a>
            <nav class="navegacion">
                <a href="productoresFront.php">Productores</a>
                <a href="floristeriasFront.php">Floristerias</a>
                <a href="facturasSubastaFront.php">Facturas Subasta</a>
            </nav>
        </div>
    </header>