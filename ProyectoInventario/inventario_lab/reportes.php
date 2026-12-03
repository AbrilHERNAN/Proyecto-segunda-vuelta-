<?php
require 'conexion.php';

$labs = $conexion->query("SELECT * FROM laboratorios")->fetchAll();
$total = 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reportes</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<?php include 'menu.php'; ?>
<div class="contenido">
    <h2>Inventario por laboratorio</h2>
    <p><a href="exportar.php">Exportar a CSV / Excel</a></p>

    <?php foreach ($labs as $l) {
        $sql = $conexion->prepare("SELECT * FROM equipos WHERE id_lab = ?");
        $sql->execute([$l['id_lab']]);
        $subtotal = 0;
    ?>
    <h3><?= htmlspecialchars($l['nombre']) ?></h3>
    <table>
        <tr><th>Código</th><th>Descripción</th><th>Estatus</th><th>Costo (MXN)</th></tr>
        <?php foreach ($sql->fetchAll() as $e) {
            $subtotal += $e['costo_unitario'];
        ?>
        <tr>
            <td><?= htmlspecialchars($e['codigo_inventario']) ?></td>
            <td><?= htmlspecialchars($e['descripcion']) ?></td>
            <td><?= $e['estatus'] ?></td>
            <td>$<?= number_format($e['costo_unitario'], 2) ?></td>
        </tr>
        <?php } ?>
        <tr><td colspan="3"><b>Subtotal</b></td><td><b>$<?= number_format($subtotal, 2) ?></b></td></tr>
    </table>
    <?php $total += $subtotal; } ?>

    <h2>Valor total: $<?= number_format($total, 2) ?> MXN</h2>
</div>
</body>
</html>
