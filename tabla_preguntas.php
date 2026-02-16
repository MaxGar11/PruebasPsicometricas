<!--
    Archivo donde se crea la tabla que contiene las tablas con las preguntas y sus opciones
    Este archivo es donde se realizan las consultas para obtener cada pregunta con sus opciones
    Cada botón contenido a cada pregunta redirecciona el modal de edicion o eliminación de la prueba correspondiente
    Por su parte, los botones de agregar pregunta redireccionan al modal correspondiente a cada prueba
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
$prueba = in_array($prueba, ['all', 'cleaver', '16pf']) ? $prueba : 'all';

function renderCleaver($conn)
{
    //Para listar las preguntas de la prueba Cleaver se hacen uso las tablas preguntas_cleaver y opciones_cleaver
    // preguntas_cleaver contiene el orden en que se muestran las preguntas y su campo activo para mostrarla o no en la prueba
    $sql_cleaver = "SELECT pc.id, pc.orden, oc.id AS id_opcion, oc.texto_opcion, oc.factor_m, oc.factor_l
    FROM preguntas_cleaver pc
    JOIN opciones_cleaver oc ON pc.id = oc.id_pregunta
    WHERE pc.activo = 1
    ORDER BY pc.orden, oc.id";

    $resultado = mysqli_query($conn, $sql_cleaver);

    $cleaver = [];
    while ($fila = mysqli_fetch_assoc($resultado)) {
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

    ob_start(); ?>

    <div class="mb-4">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="fw-bold mb-0">Preguntas Cleaver</h5>
        </div>

        <table id="tabla-cleaver" class="table table-striped align-middle nowrap w-100">
            <thead class="table-light">
                <tr>
                    <th data-priority="1">Bloque</th>
                    <th>Opción 1</th>
                    <th>Opción 2</th>
                    <th>Opción 3</th>
                    <th>Opción 4</th>
                    <th class="text-center" data-priority="2">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cleaver as $id => $bloque): ?>
                    <tr>
                        <td><?= (int)$bloque['orden'] ?></td>
                        <td><?= htmlspecialchars($bloque['opciones'][0]['texto'] ?? '') ?></td>
                        <td><?= htmlspecialchars($bloque['opciones'][1]['texto'] ?? '') ?></td>
                        <td><?= htmlspecialchars($bloque['opciones'][2]['texto'] ?? '') ?></td>
                        <td><?= htmlspecialchars($bloque['opciones'][3]['texto'] ?? '') ?></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#modal_edicionCleaver"
                                onclick='editarCleaver(
                                // Envío de contenido del bloque hacia el modal de edicion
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
    </div>
<?php
    return ob_get_clean();
}


function render16pf($conn)
{
    //Para listar las preguntas de la prueba 16PF se hace uso de las tablas preguntas_16pf y opciones_16pf
    //preguntas_16pf contiene contiene la pregunta textual, su orden y el factor al que corresponde
    //opciones_16pf contiene las opciones de cada pregunta y el texto propio de cada una
    $sql_16pf = "SELECT p.id as id_pregunta, p.pregunta, p.orden, p.factor,
      o.id as id_opcion, o.texto_opcion, e.puntos
    FROM preguntas_16pf p
    JOIN opciones_16pf o ON p.id = o.id_pregunta
    LEFT JOIN evaluacion_16pf e ON o.id = e.id_opcion AND p.id = e.id_pregunta
    WHERE p.activo = 1
    ORDER BY p.orden, o.id";

    $resultado = mysqli_query($conn, $sql_16pf);

    $pf16 = [];
    while ($fila = mysqli_fetch_assoc($resultado)) {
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

    ob_start(); ?>
    <div class="mb-2">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h5 class="fw-bold mb-0">Preguntas 16pf</h5>
        </div>

        <table id="tabla-16pf" class="table table-striped align-middle nowrap w-100">
            <thead class="table-light">
                <tr>
                    <th data-priority="1">N°</th>
                    <th data-priority="1">Pregunta</th>
                    <th data-priority="4">Opción 1</th>
                    <th data-priority="5">Opción 2</th>
                    <th data-priority="6">Opción 3</th>
                    <th class="text-center" data-priority="2">Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($pf16 as $id => $pregunta): ?>
                    <tr>
                        <td><?= (int)$pregunta['orden'] ?></td>
                        <td><?= htmlspecialchars($pregunta['pregunta']) ?></td>
                        <td><?= htmlspecialchars($pregunta['opciones'][0]['texto'] ?? '') ?></td>
                        <td><?= htmlspecialchars($pregunta['opciones'][1]['texto'] ?? '') ?></td>
                        <td><?= htmlspecialchars($pregunta['opciones'][2]['texto'] ?? '') ?></td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-primary"
                                data-bs-toggle="modal"
                                data-bs-target="#modal_edicion16pf"
                                onclick='editar16pf(
                                    <?= (int)$id ?>,
                                    <?= (int)$pregunta["orden"] ?>,
                                    <?= json_encode($pregunta["pregunta"]) ?>,
                                    <?= json_encode($pregunta["factor"]) ?>,
                                    <?= (int)($pregunta["opciones"][0]["id_opcion"] ?? 0) ?>,
                                    <?= json_encode($pregunta["opciones"][0]["texto"] ?? "") ?>,
                                    <?= json_encode($pregunta["opciones"][0]["puntos"] ?? "") ?>,
                                    <?= (int)($pregunta["opciones"][1]["id_opcion"] ?? 0) ?>,
                                    <?= json_encode($pregunta["opciones"][1]["texto"] ?? "") ?>,
                                    <?= json_encode($pregunta["opciones"][1]["puntos"] ?? "") ?>,
                                    <?= (int)($pregunta["opciones"][2]["id_opcion"] ?? 0) ?>,
                                    <?= json_encode($pregunta["opciones"][2]["texto"] ?? "") ?>,
                                    <?= json_encode($pregunta["opciones"][2]["puntos"] ?? "") ?>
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
    </div>
<?php
    return ob_get_clean();
}

if ($prueba === 'cleaver') {
    echo renderCleaver($conn);
} elseif ($prueba === '16pf') {
    echo render16pf($conn);
} else {
    echo renderCleaver($conn);
    echo render16pf($conn);
}
?>