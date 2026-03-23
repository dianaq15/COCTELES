<?php
// logger.php

function registrarLog($nivel, $mensaje, $contexto = []) {
    // Apuntamos al archivo que ya tienes en tu servidor
    $archivoLog = __DIR__ . '/errores_log.txt'; 
    
    $logData = [
        'timestamp' => date('Y-m-d\TH:i:s\Z'),
        'level'     => $nivel,
        'message'   => $mensaje,
        'context'   => $contexto
    ];
    
    // Escribimos en el archivo en formato JSON
    file_put_contents($archivoLog, json_encode($logData) . PHP_EOL, FILE_APPEND);
}
?>