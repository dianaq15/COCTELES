<?php
include("conexion.php");

if(isset($_GET['id'])) {

    $id = intval($_GET['id']);

    $sql = "UPDATE productos SET clicks = clicks + 1 WHERE id = $id";
    $conn->query($sql);
}

header("Location: index.php");
exit();
?>
