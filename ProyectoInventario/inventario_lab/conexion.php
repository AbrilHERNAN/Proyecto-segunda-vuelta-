<?php
date_default_timezone_set('America/Mexico_City');

$conexion = new PDO('mysql:host=localhost;dbname=inventario_lab;charset=utf8mb4', 'root', '');
$conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Dias de retraso entre la fecha limite y la fecha de entrega
function dias_retraso($limite, $entrega)
{
    if ($entrega <= $limite) {
        return 0;
    }
    $a = new DateTime($limite);
    $b = new DateTime($entrega);
    return $a->diff($b)->days;
}
