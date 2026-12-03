<?php
require 'conexion.php';

header('Content-Type: text/csv; charset=UTF-8');
header('Content-Disposition: attachment; filename=inventario.csv');

$archivo = fopen('php://output', 'w');
fwrite($archivo, "\xEF\xBB\xBF"); // para que Excel muestre los acentos
fputcsv($archivo, ['Laboratorio', 'Codigo', 'Descripcion', 'Marca y modelo', 'Estatus', 'Costo MXN'], ',', '"', '');

$filas = $conexion->query("SELECT l.nombre, e.codigo_inventario, e.descripcion, e.marca_modelo, e.estatus, e.costo_unitario
    FROM equipos e INNER JOIN laboratorios l ON e.id_lab = l.id_lab ORDER BY l.nombre")->fetchAll(PDO::FETCH_NUM);

$total = 0;
foreach ($filas as $fila) {
    fputcsv($archivo, $fila, ',', '"', '');
    $total += $fila[5];
}
fputcsv($archivo, ['', '', '', '', 'Total', number_format($total, 2, '.', '')], ',', '"', '');
fclose($archivo);
