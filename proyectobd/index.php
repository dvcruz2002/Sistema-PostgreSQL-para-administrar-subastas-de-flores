<?php
    require 'includes/funciones.php';
    incluirTemplate('header', $inicio = true);
?>


    <main class="contenedor seccion">
        <h1>Más sobre el negocio de las flores</h1>
        <div class="iconos-negocio">
            <div class="icono">
                <img src="build/img/icono1.svg" alt="icono produccion" loading="lazy">
                <h3>Producción</h3>
                <p>Los productores cultivan flores en invernaderos o campos, asegurando su calidad y frescura.</p>
            </div>
            <div class="icono">
                <img src="build/img/icono2.svg" alt="icono subasta" loading="lazy">
                <h3>Subasta</h3>
                <p>Las flores se subastan a mayoristas y minoristas, determinando precios y distribución.</p>
            </div>
            <div class="icono">
                <img src="build/img/icono3.svg" alt="icono venta" loading="lazy">
                <h3>Venta</h3>
                <p>Las floristerías compran las flores, crean arreglos y los venden a los consumidores para diversas ocasiones.</p>
            </div>
        </div>
    </main>

    <?php
    incluirTemplate('footer');
    ?>