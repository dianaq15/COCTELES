<?php
include("conexion.php");

$ip = $_SERVER['REMOTE_ADDR'];
$ua = $_SERVER['HTTP_USER_AGENT'];

/* Detectar navegador */
if (strpos($ua, 'Edg') !== false) {
    $navegador = "Microsoft Edge";
} elseif (strpos($ua, 'Chrome') !== false) {
    $navegador = "Google Chrome";
} elseif (strpos($ua, 'Firefox') !== false) {
    $navegador = "Mozilla Firefox";
} elseif (strpos($ua, 'Safari') !== false) {
    $navegador = "Safari";
} else {
    $navegador = "Desconocido";
}

/* Detectar sistema operativo */
if (strpos($ua, 'Windows NT 10.0') !== false) {
    $sistema = "Windows 10";
} elseif (strpos($ua, 'Windows NT 11.0') !== false) {
    $sistema = "Windows 11";
} elseif (strpos($ua, 'Mac') !== false) {
    $sistema = "MacOS";
} elseif (strpos($ua, 'Android') !== false) {
    $sistema = "Android";
} elseif (strpos($ua, 'iPhone') !== false) {
    $sistema = "iOS";
} else {
    $sistema = "Desconocido";
}

/* Detectar arquitectura */
if (strpos($ua, 'Win64') !== false || strpos($ua, 'x64') !== false) {
    $arquitectura = "64 bits";
} else {
    $arquitectura = "32 bits";
}

$infoCompleta = "$navegador - $sistema - $arquitectura";

$sql = "INSERT INTO visitas (ip_usuario, navegador, fecha_visita)
        VALUES ('$ip', '$infoCompleta', NOW())";

$conn->query($sql);
?>
