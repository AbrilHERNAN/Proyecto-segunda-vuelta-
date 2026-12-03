<?php
require 'conexion.php';

$resumen = $conexion->query("SELECT estatus, COUNT(*) AS total FROM equipos GROUP BY estatus")->fetchAll();
$activos = $conexion->query("SELECT p.*, e.codigo_inventario, e.descripcion FROM prestamos p
    INNER JOIN equipos e ON p.id_equipo = e.id_equipo
    WHERE p.estado_prestamo = 'Activo'")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="10">
    <title>Inicio</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<?php include 'menu.php'; ?>
<div class="contenido">
    <h2>Disponibilidad de equipos</h2>
    <table>
        <tr><th>Estatus</th><th>Cantidad</th></tr>
        <?php foreach ($resumen as $r) { ?>
        <tr><td><?= $r['estatus'] ?></td><td><?= $r['total'] ?></td></tr>
        <?php } ?>
    </table>

    <h2>Préstamos activos</h2>
    <table>
        <tr><th>Equipo</th><th>Solicitante</th><th>Fecha límite</th><th>Días de retraso</th></tr>
        <?php foreach ($activos as $p) { ?>
        <tr>
            <td><?= htmlspecialchars($p['codigo_inventario'] . ' - ' . $p['descripcion']) ?></td>
            <td><?= htmlspecialchars($p['solicitante']) ?></td>
            <td><?= $p['fecha_limite'] ?></td>
            <td><?= dias_retraso($p['fecha_limite'], date('Y-m-d')) ?></td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
