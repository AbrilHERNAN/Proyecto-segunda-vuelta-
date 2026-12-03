<?php
require 'conexion.php';
$mensaje = '';
$hoy = date('Y-m-d');

// Salida: el equipo pasa a Prestado
if (isset($_POST['prestar'])) {
    if ($_POST['fecha_limite'] < $hoy) {
        $mensaje = 'La fecha límite no puede ser anterior a hoy';
    } else {
        try {
            $conexion->beginTransaction();

            $sql = $conexion->prepare("UPDATE equipos SET estatus = 'Prestado'
                WHERE id_equipo = ? AND estatus = 'Operativo'");
            $sql->execute([$_POST['id_equipo']]);
            if ($sql->rowCount() == 0) {
                throw new Exception('El equipo no está disponible');
            }

            $sql = $conexion->prepare("INSERT INTO prestamos
                (id_equipo, solicitante, matricula_o_nomina, fecha_prestamo, fecha_limite, estado_prestamo)
                VALUES (?, ?, ?, ?, ?, 'Activo')");
            $sql->execute([$_POST['id_equipo'], $_POST['solicitante'], $_POST['matricula'], $hoy, $_POST['fecha_limite']]);

            $conexion->commit();
            $mensaje = 'Préstamo registrado';
        } catch (Exception $e) {
            $conexion->rollBack();
            $mensaje = 'No se registró el préstamo: el equipo no está disponible o hubo un error';
        }
    }
}

// Reingreso: el equipo regresa a Operativo
if (isset($_POST['devolver'])) {
    try {
        $conexion->beginTransaction();

        $sql = $conexion->prepare("SELECT * FROM prestamos WHERE id_prestamo = ? AND estado_prestamo = 'Activo'");
        $sql->execute([$_POST['id_prestamo']]);
        $p = $sql->fetch();
        if (!$p) {
            throw new Exception('El préstamo ya fue devuelto');
        }

        $sql = $conexion->prepare("UPDATE prestamos SET estado_prestamo = 'Devuelto', fecha_devolucion = ?
            WHERE id_prestamo = ?");
        $sql->execute([$hoy, $p['id_prestamo']]);

        $sql = $conexion->prepare("UPDATE equipos SET estatus = 'Operativo' WHERE id_equipo = ?");
        $sql->execute([$p['id_equipo']]);

        $conexion->commit();
        $mensaje = 'Equipo devuelto. Días de retraso: ' . dias_retraso($p['fecha_limite'], $hoy);
    } catch (Exception $e) {
        $conexion->rollBack();
        $mensaje = 'No se pudo registrar la devolución';
    }
}

$disponibles = $conexion->query("SELECT * FROM equipos WHERE estatus = 'Operativo'")->fetchAll();
$prestamos = $conexion->query("SELECT p.*, e.codigo_inventario, e.descripcion FROM prestamos p
    INNER JOIN equipos e ON p.id_equipo = e.id_equipo ORDER BY p.id_prestamo DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Préstamos</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
<?php include 'menu.php'; ?>
<div class="contenido">
    <?php if ($mensaje) { echo "<p class='mensaje'>$mensaje</p>"; } ?>

    <h2>Registrar préstamo</h2>
    <form method="post">
        Equipo:
        <select name="id_equipo" required>
            <?php foreach ($disponibles as $e) { ?>
            <option value="<?= $e['id_equipo'] ?>"><?= htmlspecialchars($e['codigo_inventario'] . ' - ' . $e['descripcion']) ?></option>
            <?php } ?>
        </select>
        Solicitante: <input type="text" name="solicitante" required>
        Matrícula o nómina: <input type="text" name="matricula" required>
        Fecha límite: <input type="date" name="fecha_limite" min="<?= $hoy ?>" required>
        <button type="submit" name="prestar">Prestar</button>
    </form>

    <h2>Historial de préstamos</h2>
    <table>
        <tr><th>Equipo</th><th>Solicitante</th><th>Matrícula/Nómina</th><th>Préstamo</th><th>Límite</th><th>Devolución</th><th>Retraso (días)</th><th>Estado</th><th>Acción</th></tr>
        <?php foreach ($prestamos as $p) { ?>
        <tr>
            <td><?= htmlspecialchars($p['codigo_inventario'] . ' - ' . $p['descripcion']) ?></td>
            <td><?= htmlspecialchars($p['solicitante']) ?></td>
            <td><?= htmlspecialchars($p['matricula_o_nomina']) ?></td>
            <td><?= $p['fecha_prestamo'] ?></td>
            <td><?= $p['fecha_limite'] ?></td>
            <td><?= $p['fecha_devolucion'] ?></td>
            <td><?= dias_retraso($p['fecha_limite'], $p['fecha_devolucion'] ?: $hoy) ?></td>
            <td><?= $p['estado_prestamo'] ?></td>
            <td>
                <?php if ($p['estado_prestamo'] == 'Activo') { ?>
                <form method="post">
                    <input type="hidden" name="id_prestamo" value="<?= $p['id_prestamo'] ?>">
                    <button type="submit" name="devolver">Devolver</button>
                </form>
                <?php } ?>
            </td>
        </tr>
        <?php } ?>
    </table>
</div>
</body>
</html>
