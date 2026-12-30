<!--
  AVISO: Este código forma parte de una simulación educativa de concienciación
  sobre phishing realizada en un entorno controlado. No debe utilizarse con
  fines maliciosos ni contra objetivos sin autorización previa explícita.
-->



<?php
header('Content-Type: text/plain; charset=utf-8');

if (isset($_POST['texto']) && trim($_POST['texto']) !== '') {
    $texto = trim($_POST['texto']) . PHP_EOL;
    $archivo = __DIR__ . '/datos.txt';

    $resultado = file_put_contents($archivo, $texto, FILE_APPEND | LOCK_EX);

    if ($resultado !== false) {
        echo "OK";
    } else {
        http_response_code(500);
        echo "Error al escribir en datos.txt. Revisa los permisos de la carpeta.";
    }
} else {
    http_response_code(400);
    echo "No se recibió ningún texto.";
}
?>
