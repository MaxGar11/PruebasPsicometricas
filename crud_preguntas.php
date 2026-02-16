<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preguntas</title>
    <link rel="icon" href="img/icoc.png" type="image/x-icon">
    <link rel="stylesheet" href="css/crud_preguntas.css">
    <link rel="stylesheet" href="css/botones.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- DataTables (para búsqueda + responsive + prioridades) -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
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

    <!-- Consulta de preguntas -->
    <?php

    include("conexion.php");
    /* Lista preguntas Cleaver */
    $sql_cleaver = "SELECT pc.id, pc.orden, oc.id AS id_opcion, oc.texto_opcion, oc.factor_m, oc.factor_l
        FROM preguntas_cleaver pc
        JOIN opciones_cleaver oc ON pc.id = oc.id_pregunta
        WHERE pc.activo = 1
        ORDER BY pc.orden, oc.id";

    $resultado_cleaver = mysqli_query($conn, $sql_cleaver);

    $cleaver = [];
    while ($fila = mysqli_fetch_assoc($resultado_cleaver)) {
        $id = $fila['id'];
        if (!isset($cleaver[$id])) {
            $cleaver[$id] = [
                'orden' => $fila['orden'],
                'opciones' => []
            ];
        }
        $cleaver[$id]['opciones'][] = [
            'id_opcion' => $fila['id_opcion'],
            'texto' => $fila['texto_opcion'],
            'factor_m' => $fila['factor_m'],
            'factor_l' => $fila['factor_l']
        ];
    }

    /* Lista preguntas 16pf */
    $sql_16pf = "SELECT p.id as id_pregunta, p.pregunta, p.orden, p.factor, o.id as id_opcion, o.texto_opcion, e.puntos
        FROM preguntas_16pf p
        JOIN opciones_16pf o ON p.id = o.id_pregunta
        LEFT JOIN evaluacion_16pf e ON o.id = e.id_opcion AND p.id = e.id_pregunta
        WHERE p.activo = 1
        ORDER BY p.orden, o.id";

    $resultado_16pf = mysqli_query($conn, $sql_16pf);
    /*
    // DEPURACIÓN 
    echo "<pre>";
    echo "consulta 16pf:\n";
    while ($fila = mysqli_fetch_assoc($resultado_16pf)) {
        print_r($fila);
    }
    echo "</pre>";
    die(); 
    */

    $pf16 = [];
    while ($fila = mysqli_fetch_assoc($resultado_16pf)) {
        $id = $fila['id_pregunta'];
        if (!isset($pf16[$id])) {
            $pf16[$id] = [
                'orden' => $fila['orden'],
                'pregunta' => $fila['pregunta'],
                'factor' => $fila['factor'],
                'opciones' => []
            ];
        }
        $pf16[$id]['opciones'][] = [
            'id_opcion' => $fila['id_opcion'],
            'texto' => $fila['texto_opcion'],
            'puntos' => $fila['puntos']
        ];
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


    <!--<div id="PreguntasCleaver" class="container-fluid">
            <h1 class="text-center mt-4 mb-4">Gestión de Preguntas Cleaver</h1>
            <button type="button" class="btn btn-success">Agregar</button>
        </div>-->

    <div class="container my-4" id="PreguntasCleaver">
        <?php include("modalpreguntaCleaver.php"); ?>
        <!-- Header -->

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold">Gestión de Preguntas Cleaver</h4>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" data-bs-toggle="modal"
                    data-bs-target="#modalpreguntaCleaver">Añadir pregunta</button>
            </div>
        </div>
        <div class="table-responsive shadow-sm rounded">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Bloque</th>
                        <th>Opción 1</th>
                        <th>Opción 2</th>
                        <th>Opción 3</th>
                        <th>Opción 4</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cleaver as $id => $bloque): ?>
                        <tr>
                            <td><?= $bloque['orden'] ?></td>
                            <td><?= $bloque['opciones'][0]['texto'] ?? '' ?></td>
                            <td><?= $bloque['opciones'][1]['texto'] ?? '' ?></td>
                            <td><?= $bloque['opciones'][2]['texto'] ?? '' ?></td>
                            <td><?= $bloque['opciones'][3]['texto'] ?? '' ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modal_edicionCleaver"
                                    onclick='editarCleaver(
                                        <?= (int)$id ?>,
                                        <?= (int)$bloque["orden"] ?>,

                                        <?= json_encode($bloque["opciones"][0]["texto"] ?? "") ?>,
                                        <?= json_encode($bloque["opciones"][0]["factor_m"] ?? "") ?>,
                                        <?= json_encode($bloque["opciones"][0]["factor_l"] ?? "") ?>,

                                        <?= json_encode($bloque["opciones"][1]["texto"] ?? "") ?>,
                                        <?= json_encode($bloque["opciones"][1]["factor_m"] ?? "") ?>,
                                        <?= json_encode($bloque["opciones"][1]["factor_l"] ?? "") ?>,

                                        <?= json_encode($bloque["opciones"][2]["texto"] ?? "") ?>,
                                        <?= json_encode($bloque["opciones"][2]["factor_m"] ?? "") ?>,
                                        <?= json_encode($bloque["opciones"][2]["factor_l"] ?? "") ?>,

                                        <?= json_encode($bloque["opciones"][3]["texto"] ?? "") ?>,
                                        <?= json_encode($bloque["opciones"][3]["factor_m"] ?? "") ?>,
                                        <?= json_encode($bloque["opciones"][3]["factor_l"] ?? "") ?>,

                                        <?= (int)($bloque["opciones"][0]["id_opcion"] ?? 0) ?>,
                                        <?= (int)($bloque["opciones"][1]["id_opcion"] ?? 0) ?>,
                                        <?= (int)($bloque["opciones"][2]["id_opcion"] ?? 0) ?>,
                                        <?= (int)($bloque["opciones"][3]["id_opcion"] ?? 0) ?>
                                    )'>
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                <button class="btn btn-sm btn-outline-danger" onclick="eliminarCleaver(<?= (int)$id ?>)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
            <?php include("modal_edicionCleaver.php"); ?>
            <?php include("modal_eliminar_bloque.php"); ?>
        </div>


    </div>


    <div class="container my-4" id="PreguntasCleaver">
        <?php include("modalpregunta16pf.php"); ?>
        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold">Gestión de Preguntas 16pf</h4>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" data-bs-toggle="modal"
                    data-bs-target="#modalpregunta16pf">Añadir pregunta</button>
                <!--
                <button class="btn btn-outline-secondary">Import members</button>
                <button class="btn btn-outline-secondary">Export members (Excel)</button>
                <button class="btn btn-outline-primary">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                -->
            </div>
        </div>
        <div class="table-responsive shadow-sm rounded">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>N°</th>
                        <th>Pregunta</th>
                        <th>Opción 1</th>
                        <th>Opción 2</th>
                        <th>Opción 3</th>
                        <th class="text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody>

                    <?php foreach ($pf16 as $id => $pregunta): ?>
                        <tr>
                            <td><?= $pregunta['orden'] ?></td>
                            <td><?= $pregunta['pregunta'] ?></td>
                            <td><?= $pregunta['opciones'][0]['texto'] ?? '' ?></td>
                            <td><?= $pregunta['opciones'][1]['texto'] ?? '' ?></td>
                            <td><?= $pregunta['opciones'][2]['texto'] ?? '' ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal"
                                    data-bs-target="#modal_edicion16pf"
                                    onclick='editar16pf(
                                        <?= (int)$id ?>,
                                        <?= (int)$pregunta["orden"] ?>,
                                        <?= json_encode($pregunta["pregunta"]) ?>,
                                        <?= json_encode($pregunta["factor"]) ?>,
                                        <?= (int)$pregunta["opciones"][0]["id_opcion"] ?>,
                                        <?= json_encode($pregunta["opciones"][0]["texto"]) ?>,
                                        <?= json_encode($pregunta["opciones"][0]["puntos"]) ?>,
                                        <?= (int)$pregunta["opciones"][1]["id_opcion"] ?>,
                                        <?= json_encode($pregunta["opciones"][1]["texto"]) ?>,
                                        <?= json_encode($pregunta["opciones"][1]["puntos"]) ?>,
                                        <?= (int)$pregunta["opciones"][2]["id_opcion"] ?>,
                                        <?= json_encode($pregunta["opciones"][2]["texto"]) ?>,
                                        <?= json_encode($pregunta["opciones"][2]["puntos"]) ?>
                                    )'>
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button class="btn btn-sm btn-outline-danger" onclick="eliminar16pf(<?= (int)$id ?>)">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                </tbody>
            </table>
            <?php include("modal_edicion16pf.php"); ?>
            <?php include("modal_eliminar_16pf.php"); ?>
        </div>


    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function eliminar16pf(id) {
            document.getElementById('delete_id_16pf').value = id;

            const modal = new bootstrap.Modal(
                document.getElementById('modalEliminar16pf')
            );
            modal.show();
        }

        function eliminarCleaver(id) {
            document.getElementById('delete_id_bloque').value = id;

            const modal = new bootstrap.Modal(
                document.getElementById('modalEliminarBloque')
            );
            modal.show();
        }
    </script>

</body>

</html>