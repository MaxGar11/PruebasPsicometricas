<!--
    Archivo donde se crea la tabla que contiene la tabla con las aspirantes que han presentado alguna o ambas pruebas
    Este archivo es donde se realizan las consultas para obtener cada usuario que ha presentado cada prueba, y 
    se muestra en una tabla con su respectiva información. 
    El botón ubicado en la columna "Resultados" redirige a la página resultados.php, donde se muestran los resultados de cada 
    prueba de cada aspirante, y se pueden descargar los archivos correspondientes a cada prueba.
-->
<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['rol'] !== 'admin') {
    http_response_code(403);
    header("index.php");
    exit;
}

include("conexion.php");

$prueba = $_GET['prueba'] ?? 'all';

$where = "u.activo = 1 AND (u.cleaver_realizado = 1 OR u.16pf_realizado = 1)";

if ($prueba === 'cleaver') {
    $where = "u.activo = 1 AND u.cleaver_realizado = 1";
}
if ($prueba === '16pf') {
    $where = "u.activo = 1 AND u.16pf_realizado = 1";
}

$sql = "
    SELECT u.id, u.nombre, u.apellidos, u.user, 
           u.cleaver_realizado, u.16pf_realizado, u.fecha_creacion,
           DATE_FORMAT(u.fecha_creacion, '%d/%m/%Y %H:%i') AS fecha_mostrar
    FROM usuarios u
    WHERE $where
    ORDER BY u.id DESC
";

$usuarios_resultado = mysqli_query($conn, $sql);
?>

<table id="tabla-aspirantes" class="table table-striped table-bordered align-middle">
    <thead class="table-light text-center">
        <tr>
            <th data-priority="1">Nombre</th>
            <th>Usuario</th>
            <th>Fecha de Creación</th>
            <th>Cleaver</th>
            <th>16PF</th>
            <th data-priority="2">Gráficas</th>
        </tr>
    </thead>
    <tbody>
        <?php while ($fila = mysqli_fetch_assoc($usuarios_resultado)): ?>
            <tr class="text-center">
                <td><?= $fila['nombre'] . ' ' . $fila['apellidos'] ?></td>
                <td><?= $fila['user'] ?></td>
                <td><?= $fila['fecha_creacion'] ?></td>

                <td>
                    <?= $fila['cleaver_realizado']
                        ? '<span class="badge bg-success">Hecho</span>'
                        : '<span class="badge bg-secondary">No hecho</span>' ?>
                </td>

                <td>
                    <?= $fila['16pf_realizado']
                        ? '<span class="badge bg-success">Hecho</span>'
                        : '<span class="badge bg-secondary">No hecho</span>' ?>
                </td>

                <td>
                    <a href="graficas_resultados.php?id=<?= $fila['id'] ?>"
                        class="btn btn-sm btn-outline-success">
                        <i class="bi bi-graph-up"></i>
                    </a>
                </td>
            </tr>
        <?php endwhile; ?>
    </tbody>
</table>