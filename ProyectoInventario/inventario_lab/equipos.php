<?php
require 'conexion.php';
$mensaje = '';
$opciones = ['Operativo', 'Mantenimiento', 'Baja'];

// Alta de equipo
if (isset($_POST['guardar'])) {
    if ($_POST['costo_unitario'] < 0 || !in_array($_POST['estatus'], $opciones)) {
        $mensaje = 'Datos no válidos';
    } else {
        try {
            $sql = $conexion->prepare("INSERT INTO equipos
                (id_lab, codigo_inventario, descripcion, marca_modelo, costo_unitario, estatus)
                VALUES (?, ?, ?, ?, ?, ?)");
            $sql->execute([$_POST['id_lab'], $_POST['codigo_inventario'], $_POST['descripcion'],
                $_POST['marca_modelo'], $_POST['costo_unitario'], $_POST['estatus']]);
            $mensaje = 'Equipo guardado';
        } catch (PDOException $e) {
            $mensaje = 'No se pudo guardar. Revisa que el código no esté repetido.';
        }
    }
}

// Cambio de estatus (no aplica a equipos prestados)
if (isset($_POST['cambiar']) && in_array($_POST['estatus'], $opciones)) {
    $sql = $conexion->prepare("UPDATE equipos SET estatus = ? WHERE id_equipo = ? AND estatus <> 'Prestado'");
    $sql->execute([$_POST['estatus'], $_POST['id_equipo']]);
    $mensaje = 'Estatus actualizado';
}

$labs = $conexion->query("SELECT * FROM laboratorios")->fetchAll();
$equipos = $conexion->query("SELECT e.*, l.nombre FROM equipos e
    INNER JOIN laboratorios l ON e.id_lab = l.id_lab ORDER BY e.codigo_inventario")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Equipos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<?php include 'menu.php'; ?>
<div class="contenido">
    <?php if ($mensaje) { echo "<p class='mensaje'>$mensaje</p>"; } ?>

    <h2>Alta de equipo</h2>
    <form method="post">
        Código: <input type="text" name="codigo_inventario" required>
        Descripción: <input type="text" name="descripcion" required>
        Marca y modelo: <input type="text" name="marca_modelo" required>
        Costo unitario: <input type="number" name="costo_unitario" step="0.01" min="0" required>
        <br>
        Laboratorio:
        <select name="id_lab" required>
            <?php foreach ($labs as $l) { ?>
            <option value="<?= $l['id_lab'] ?>"><?= htmlspecialchars($l['nombre']) ?></option>
            <?php } ?>
        </select>
        Estatus:
        <select name="estatus">
            <?php foreach ($opciones as $o) { echo "<option>$o</option>"; } ?>
        </select>
        <button type="submit" name="guardar">Guardar</button>
    </form>

    <h2>Lista de equipos</h2>
    <table>
        <tr><th>Código</th><th>Descripción</th><th>Marca y modelo</th><th>Laboratorio</th><th>Costo</th><th>Estatus</th><th>Cambiar estatus</th></tr>
        <?php foreach ($equipos as $e) { ?>
        <tr>
            <td><?= htmlspecialchars($e['codigo_inventario']) ?></td>
            <td><?= htmlspecialchars($e['descripcion']) ?></td>
            <td><?= htmlspecialchars($e['marca_modelo']) ?></td>
            <td><?= htmlspecialchars($e['nombre']) ?></td>
            <td>$<?= number_format($e['costo_unitario'], 2) ?></td>
            <td><?= $e['estatus'] ?></td>
            <td>
                <?php if ($e['estatus'] != 'Prestado') { ?>
                <form method="post">
                    <input type="hidden" name="id_equipo" value="<?= $e['id_equipo'] ?>">
                    <select name="estatus">
                        <?php foreach ($opciones as $o) {
                            $sel = $o == $e['estatus'] ? 'selected' : '';
                            echo "<option $sel>$o</option>";
                        } ?>
                    </select>
                    <button type="submit" name="cambiar">Cambiar</button>
                </form>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
