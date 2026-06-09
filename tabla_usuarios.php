    <!-- Consulta de usuarios -->
    <?php
    session_start();

    if (!isset($_SESSION['login']) || $_SESSION['rol'] !== 'admin') {
        http_response_code(403);
        header("Location: index.php");
        exit;
    }

    include("conexion.php");

    $usuario_tipo = $_GET['tipo_user'] ?? 'all';

    $where = "u.activo = 1 AND (u.rol = 'aspirante' OR u.rol = 'admin')";

    if ($usuario_tipo === 'aspirante') {
        $where = "u.activo = 1 AND u.rol = 'aspirante'";
    }
    if ($usuario_tipo === 'admin') {
        $where = "u.activo = 1 AND u.rol = 'admin'";
    }

    /* Lista de usuarios */
    $sql_usuarios = "SELECT u.id, u.nombre, u.apellidos, u.sexo, u.rol, u.user, u.password, u.activo, u.fecha_creacion, u.cleaver_realizado, u.16pf_realizado, u.intentos_cleaver, u.intentos_16pf,
    DATE_FORMAT(u.fecha_creacion, '%d/%m/%Y %H:%i') AS fecha_mostrar
        FROM usuarios u
        WHERE $where
        ORDER BY u.id";

    $resultado_usuarios = mysqli_query($conn, $sql_usuarios);

    ?>

    <table id="tabla-usuarios" class="table table-striped table-bordered align-middle">
        <thead class="table-light text-center">
            <tr>
                <th>Nombre</th>
                <th>Rol</th>
                <th>User</th>
                <th>Fecha de Creción</th>
                <th>Contraseña</th>
                <th>Prueba Cleaver</th>
                <th>Intentos Cleaver</th>
                <th>Prueba 16PF</th>
                <th>Intentos 16PF</th>
                <th class="text-center">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($fila = mysqli_fetch_assoc($resultado_usuarios)): ?>
                <tr class="text-center">
                    <td><?= $fila['nombre'] . ' ' . $fila['apellidos'] ?></td>
                    <td><?= $fila['rol'] ?></td>
                    <td><?= $fila['user'] ?></td>
                    <td><?= $fila['fecha_creacion'] ?></td>
                    <td><?= $fila['password'] ?></td>
                    <td>
                        <?= $fila['cleaver_realizado']
                            ? '<span class="badge bg-success">Completado</span>'
                            : '<span class="badge bg-secondary">No Completado</span>' ?>
                    </td>
                    <td><?= $fila['intentos_cleaver'] ?></td>
                    <td>
                        <?= $fila['16pf_realizado']
                            ? '<span class="badge bg-success">Completado</span>'
                            : '<span class="badge bg-secondary">No Completado</span>' ?>
                    </td>
                    <td><?= $fila['intentos_16pf'] ?></td>
                    <td class="text-center">
                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                            data-bs-target="#modal_edicion_usuarios"
                            onclick='editar_usuario(
                                        <?= (int)$fila['id'] ?>,
                                        <?= json_encode($fila["nombre"] ?? "") ?>,
                                        <?= json_encode($fila["apellidos"] ?? "") ?>,
                                        <?= json_encode($fila["sexo"] ?? "") ?>,
                                        <?= json_encode($fila["rol"] ?? "") ?>,
                                        <?= json_encode($fila["user"] ?? "") ?>,
                                        <?= json_encode($fila["password"] ?? "") ?>,
                                        <?= (int)$fila["cleaver_realizado"] ?? 0 ?>,
                                        <?= (int)$fila["16pf_realizado"] ?? 0 ?>
                                    )'>
                            <i class="bi bi-pencil-square"></i>
                        </button>
                        <button class="btn btn-sm btn-outline-danger" onclick="eliminarUsuario(<?= (int)$fila['id']  ?>)">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>