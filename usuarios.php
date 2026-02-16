<!-- 
    Listado de los usuarios que están dados de alta en la base de datos, sean administradores o aspirantes
    Para cada usuario se muestra:
        - Nombre y Apellidos
        - Rol
        - User 
        - Contraseña
        - Si ha realizado la prueba Cleaver o la prueba 16PF
        - Cúantos intentos lleva de haber realizado alguna de esas dos pruebas
        - Boton para editar su informacion
        - Boton para desactivar el acceso a algun usuario

    Para la edición de la informacion de cada usuario se usa modal_edicion_usuarios.php
    Para eliminar un usuario se usa modal_eliminacion_usuario.php
-->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios</title>
    <link rel="icon" href="img/icoc.png" type="image/x-icon">
    <link rel="stylesheet" href="css/usuarios.css">
    <link rel="stylesheet" href="css/botones.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <?php
    session_start();

    if (!isset($_SESSION['login']) || $_SESSION['rol'] !== 'admin') {
        header("Location: index.php");
        exit;
    }
    ?>
    <?php if (isset($_SESSION['mensaje'])) { ?>
        <script>
            Swal.fire({
                icon: "<?php echo $_SESSION['icono']; ?>",
                title: "<?php echo $_SESSION['titulo']; ?>",
                text: "<?php echo $_SESSION['mensaje']; ?>",
                confirmButtonColor: "#3085d6"
            });
        </script>
    <?php
        unset($_SESSION['icono'], $_SESSION['titulo'], $_SESSION['mensaje']);
    } ?>

    <!-- Consulta de usuarios -->
    <?php

    include("conexion.php");
    /* Lista de usuarios */
    $sql_usuarios = "SELECT u.id, u.nombre, u.apellidos, u.sexo, u.rol, u.user, u.password, u.activo, u.cleaver_realizado, u.16pf_realizado, u.intentos_cleaver, u.intentos_16pf
        FROM usuarios u
        WHERE u.activo = 1
        ORDER BY u.id";

    $resultado_usuarios = mysqli_query($conn, $sql_usuarios);
    $usuarios = [];
    while ($fila = mysqli_fetch_assoc($resultado_usuarios)) {
        $id = $fila['id'];
        if (!isset($usuarios[$id])) {
            $usuarios[$id] = [
                'nombre' => $fila['nombre'],
                'apellidos' => $fila['apellidos'],
                'sexo' => $fila['sexo'],
                'rol' => $fila['rol'],
                'user' => $fila['user'],
                'password' => $fila['password'],
                'activo' => $fila['activo'],
                'cleaver_realizado' => $fila['cleaver_realizado'],
                '16pf_realizado' => $fila['16pf_realizado'],
                'intentos_cleaver' => $fila['intentos_cleaver'],
                'intentos_16pf' => $fila['intentos_16pf']
            ];
        }
    }
    ?>

    <div class="col-lg-1 col-md-12 col-sm-12 p-1 text-center">
        <a href="panel_admin.php" class="d-inline-block">
            <img src="img/logo.png"
                class="rounded img-fluid"
                alt="logo"
                style="cursor: pointer;">
        </a>
    </div>

    <div class="container my-4" id="PreguntasCleaver">
        <?php include("modalpreguntaCleaver.php"); ?>
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold">Gestión de Usuarios</h4>
        </div>
        <div class="table-responsive shadow-sm rounded">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Nombre</th>
                        <th>Apellidos</th>
                        <th>Rol</th>
                        <th>User</th>
                        <th>Contraseña</th>
                        <th>Prueba Cleaver</th>
                        <th>Intentos Cleaver</th>
                        <th>Prueba 16PF</th>
                        <th>Intentos 16PF</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $id => $bloque): ?>
                        <tr>
                            <td><?= $bloque['nombre'] ?></td>
                            <td><?= $bloque['apellidos'] ?></td>
                            <td><?= $bloque['rol'] ?></td>
                            <td><?= $bloque['user'] ?></td>
                            <td><?= $bloque['password'] ?></td>
                            <td>
                                <?php
                                if ($bloque['cleaver_realizado'] == 1) {
                                    echo '<span class="badge bg-success">Completado</span>';
                                } else {
                                    echo '<span class="badge bg-secondary">No completado</span>';
                                }
                                ?>
                            </td>
                            <td class="text-center"><?= $bloque['intentos_cleaver'] ?></td>
                            <td>
                                <?php
                                if ($bloque['16pf_realizado'] == 1) {
                                    echo '<span class="badge bg-success">Completado</span>';
                                } else {
                                    echo '<span class="badge bg-secondary">No completado</span>';
                                }
                                ?>
                            </td>
                            <td class="text-center"><?= $bloque['intentos_16pf'] ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                    data-bs-target="#modal_edicion_usuarios"
                                    onclick='editar_usuario(
                                        <?= (int)$id ?>,
                                        <?= json_encode($bloque["nombre"] ?? "") ?>,
                                        <?= json_encode($bloque["apellidos"] ?? "") ?>,
                                        <?= json_encode($bloque["sexo"] ?? "") ?>,
                                        <?= json_encode($bloque["rol"] ?? "") ?>,
                                        <?= json_encode($bloque["user"] ?? "") ?>,
                                        <?= json_encode($bloque["password"] ?? "") ?>,
                                        <?= (int)$bloque["cleaver_realizado"] ?? 0 ?>,
                                        <?= (int)$bloque["16pf_realizado"] ?? 0 ?>
                                    )'>
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="eliminarUsuario(<?= (int)$id  ?>)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
                <?php include("modal_edicion_usuarios.php"); ?>
                <?php include("modal_eliminacion_usuario.php"); ?>
            </table>
        </div>


    </div>



    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function eliminarUsuario(id) {
            document.getElementById('delete_id_usuario').value = id;

            const modal = new bootstrap.Modal(
                document.getElementById('modalEliminarUsuario')
            );
            modal.show();
        }
    </script>

</body>

</html>