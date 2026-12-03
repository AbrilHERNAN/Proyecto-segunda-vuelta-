<?php
require 'conexion.php';
$mensaje = '';

if (isset($_POST['guardar'])) {
    $sql = $conexion->prepare("INSERT INTO laboratorios (nombre, edificio, responsable) VALUES (?, ?, ?)");
    $sql->execute([$_POST['nombre'], $_POST['edificio'], $_POST['responsable']]);
    $mensaje = 'Laboratorio guardado';
}

$labs = $conexion->query("SELECT * FROM laboratorios")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Laboratorios</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<?php include 'menu.php'; ?>
<div class="contenido">
    <?php if ($mensaje) { echo "<p class='mensaje'>$mensaje</p>"; } ?>

    <h2>Nuevo laboratorio</h2>
    <form method="post">
        Nombre: <input type="text" name="nombre" required>
        Edificio: <input type="text" name="edificio" required>
        Responsable: <input type="text" name="responsable" required>
        <button type="submit" name="guardar">Guardar</button>
    </form>

    <h2>Lista de laboratorios</h2>
    <table>
        <tr><th>ID</th><th>Nombre</th><th>Edificio</th><th>Responsable</th></tr>
        <?php foreach ($labs as $l) { ?>
        <tr>
            <td><?= $l['id_lab'] ?></td>
            <td><?= htmlspecialchars($l['nombre']) ?></td>
            <td><?= htmlspecialchars($l['edificio']) ?></td>
            <td><?= htmlspecialchars($l['responsable']) ?></td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
