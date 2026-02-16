<!--
    Este archivo lista los aspirantes que han respondido alguna de las dos pruebas y marca
    qué prueba.
    Cada aspirante dentro de este listado tiene un boton que permite observar las graficas del usuario
    seleccionado, para ello se manda a la página de graficas_resultados.php el id del aspirante seleccionado
-->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Aspirantes</title>
    <link rel="icon" href="img/icoc.png" type="image/x-icon">
    <link rel="stylesheet" href="css/lista_aspirantes.css">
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

    <?php

    include("conexion.php");
    /* Query de listado de usuarios */
    $sql_usuarios = "SELECT u.id, u.nombre, u.apellidos, u.user, u.cleaver_realizado, u.16pf_realizado, u.intentos_cleaver, u.intentos_16pf
        FROM usuarios u
        WHERE u.activo = 1 AND (u.cleaver_realizado = 1 OR u.16pf_realizado = 1)
        ORDER BY u.id";

    $resultado_usuarios = mysqli_query($conn, $sql_usuarios);
    $usuarios = [];
    while ($fila = mysqli_fetch_assoc($resultado_usuarios)) {
        $id = $fila['id'];
        if (!isset($usuarios[$id])) {
            $usuarios[$id] = [
                'nombre' => $fila['nombre'],
                'apellidos' => $fila['apellidos'],
                'user' => $fila['user'],
                'cleaver_realizado' => $fila['cleaver_realizado'],
                '16pf_realizado' => $fila['16pf_realizado'],
                'intentos_cleaver' => $fila['intentos_cleaver'],
                'intentos_16pf' => $fila['intentos_16pf']
            ];
        }
    }
    ?>

    <div class="row align-items-center p-2">

        <div class="col-lg-1 col-md-2 col-sm-12 text-start">
            <button
                class="btn btn-outline-secondary d-flex align-items-center gap-1"
                onclick="history.back()">
                <i class="bi bi-arrow-left"></i>
                <span class="d-none d-md-inline">Regresar</span>
            </button>
        </div>

        <div class="col-lg-10 col-md-8 col-sm-12 text-center">
            <h3 class="m-0">Lista de resultados</h3>
        </div>

        <div class="col-lg-1 col-md-2 col-sm-12 text-end">
            <a href="panel_admin.php" class="d-inline-block">
                <img src="img/logo.png"
                    class="rounded img-fluid"
                    alt="logo"
                    style="cursor: pointer; max-height: 55px;">
            </a>
        </div>

    </div>


    <div class="container my-4" id="Listado_respuestas">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold text-center">Resultados de aspirantes</h4>

        </div>
        <div class="table-responsive shadow-sm rounded">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr class="text-center">
                        <th>Nombre</th>
                        <th>Usuario</th>
                        <th>Prueba Cleaver</th>
                        <th>Prueba 16PF</th>
                        <th>Gráficas</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $id => $bloque): ?>
                        <tr class="text-center">
                            <td><?= $bloque['nombre'] . ' ' . $bloque['apellidos'] ?></td>
                            <td><?= $bloque['user'] ?></td>
                            <td>
                                <?php
                                if ($bloque['cleaver_realizado'] == 1) {
                                    echo '<span class="badge bg-success">Hecho</span>';
                                } else {
                                    echo '<span class="badge bg-secondary">No hecho</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <?php
                                if ($bloque['16pf_realizado'] == 1) {
                                    echo '<span class="badge bg-success">Hecho</span>';
                                } else {
                                    echo '<span class="badge bg-secondary">No hecho</span>';
                                }
                                ?>
                            </td>
                            <td class="text-center">
                                <a href="graficas_resultados.php?id=<?= $id ?>" class="btn btn-sm btn-outline-success">
                                    <i class="bi bi-graph-up"></i>
                                </a>
                            </td>

                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>

        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>

    </script>

</body>

</html>