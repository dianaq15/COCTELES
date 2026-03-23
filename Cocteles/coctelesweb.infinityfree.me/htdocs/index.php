<?php

include("logger.php"); // <--- ¡Agregamos nuestro nuevo archivo!
include("conexion.php");
include("guardar_visita.php");

// Obtener productos
$sql = "SELECT * FROM productos";
$resultado = $conn->query($sql);

if (!$resultado) {
    registrarLog("ERROR", "Fallo la consulta de productos", ["error_db" => $conn->error]);
    die("Lo sentimos, estamos experimentando problemas técnicos.");
} else {
    registrarLog("INFO", "Catálogo cargado exitosamente", ["total_productos" => $resultado->num_rows]);
}

?>

<!DOCTYPE html>
<html>
<head>
    <title> Cocteles </title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>

<h1> 🌴Cocteleria web🌴 </h1>

<div class="contenedor">

<?php while($row = $resultado->fetch_assoc()) { ?>

   <a href="clicks.php?id=<?php echo $row['id']; ?>" style="text-decoration: none; color: inherit;">
    <div class="producto">

        <?php 
        $rutaImagen = "imagenes/" . $row['imagen'];

        if(!empty($row['imagen']) && file_exists($rutaImagen)) {
        ?>
            <img src="<?php echo $rutaImagen; ?>" width="180">
        <?php } else { ?>
            <img src="imagenes/default.jpg" width="180">
        <?php } ?>

        <h3><?php echo $row['nombre']; ?></h3>
        <p><?php echo $row['descripcion']; ?></p>

        <?php if($row['en_oferta']) { ?>

    <p class="tachado">
        $<?php echo number_format($row['precio'], 0, ',', '.'); ?>
    </p>

    <p class="oferta">
        🔥 Oferta: $<?php echo number_format($row['precio_oferta'], 0, ',', '.'); ?>
    </p>

<?php } else { ?>

    <p>
        $<?php echo number_format($row['precio'], 0, ',', '.'); ?>
    </p>

<?php } ?>

       </div>

<?php } ?>

</div>
</a>


</body>
</html>