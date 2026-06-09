<!--
    Este archivo contiene logica de graficado del usuario seleccionado en la lista de aspirantes
    Se grafíca utilizando chart.js

    Para el graficado de las dos pruebas se hacen las consultas correspondientes de las respuestas
    de cada prueba, su valor, su factor al que corresponde, entre otros.
-->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gráficas de resultados</title>
    <link rel="icon" href="img/icoc.png" type="image/x-icon">
    <link rel="stylesheet" href="css/graficas_resultados.css">
    <link rel="stylesheet" href="css/botones.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
</head>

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
$id_usuario = $_GET['id'];

//consulta de usuario para obtener datos
$sql_usuario = "SELECT nombre, apellidos, user, sexo FROM usuarios WHERE id = ?";
$stmt_usuario = mysqli_prepare($conn, $sql_usuario);
mysqli_stmt_bind_param($stmt_usuario, "i", $id_usuario);
mysqli_stmt_execute($stmt_usuario);
$result_usuario = mysqli_stmt_get_result($stmt_usuario);
$usuario = mysqli_fetch_assoc($result_usuario);
$nombre_completo = $usuario['nombre'] . ' ' . $usuario['apellidos'];
$usuario_user = $usuario['user'];
$aspirante_sexo = $usuario['sexo'];

/********************************************/
//Graficado de resultados de Prueba Cleaver
/********************************************/

$factores = ['D', 'I', 'S', 'C'];

// Se crean arreglos donde se almacenarán los resultados en los que se escogió "más" o "menos"
$MORE = array_fill_keys($factores, 0);
$LESS = array_fill_keys($factores, 0);


// Consulta para obtener los conteos de opciones "menos" por factor
$sql_less = "SELECT oc.factor_l AS factor, COUNT(*) total
            FROM respuestas_cleaver r
            JOIN opciones_cleaver oc ON r.id_opcion_l = oc.id
            WHERE r.id_usuario = ?
            GROUP BY oc.factor_l";
$stmt_less = mysqli_prepare($conn, $sql_less);
mysqli_stmt_bind_param($stmt_less, "i", $id_usuario);
mysqli_stmt_execute($stmt_less);
$result_less = mysqli_stmt_get_result($stmt_less);

while ($row = mysqli_fetch_assoc($result_less)) {
    $LESS[$row['factor']] = (int)$row['total'];
}

// Consulta para obtener los conteos de opciones "mas" por factor
$sql_more = "SELECT oc.factor_m AS factor, COUNT(*) total
            FROM respuestas_cleaver r
            JOIN opciones_cleaver oc ON r.id_opcion_m = oc.id
            WHERE r.id_usuario = ?
            GROUP BY oc.factor_m";
$stmt_more = mysqli_prepare($conn, $sql_more);
mysqli_stmt_bind_param($stmt_more, "i", $id_usuario);
mysqli_stmt_execute($stmt_more);
$result_more = mysqli_stmt_get_result($stmt_more);

while ($row = mysqli_fetch_assoc($result_more)) {
    $MORE[$row['factor']] = (int)$row['total'];
}

//Incluimos el archivo que contiene la logica de conversion de puntajes brutos a percentiles
include("percentiles_cleaver.php");

$factorHumano = $MORE;           // El Factor humano es el conteo de los resultados MORE
$presion      = $LESS;           // Conducta bajo presion es el conteo de los resultados LESS

//var_dump($factorHumano);

$motivacion = [];
$diario     = [];

foreach ($factores as $f) {
    $diario[$f]     = $MORE[$f] - $LESS[$f]; //Motivación diaria es la resta de los resultados MORE y LESS
    $motivacion[$f] = $MORE[$f] + $LESS[$f]; //Motivación diaria es la suma de los resultados MORE y LESS
}

$factorHumano_porcentaje = [];
foreach ($factores as $f) {
    $factorHumano_porcentaje[$f] = $factorHumano[$f] * 10; //Factor humano a porcentaje directo
}

$puntajes_brutos = [
    'factorHumano' => $factorHumano,
    'diario'       => $diario,
    'motivacion'   => $motivacion,
    'presion'      => $presion
];

$puntajes_percentiles = convertir_resultados_a_percentiles($puntajes_brutos);
//Llamada a la función para convertir los puntajes brutos a su equivalencia a percentil

$chartData = [
    'factorHumano' => array_values($factorHumano_porcentaje),      // Puntaje bruto (0-30)
    'presion'      => array_values($puntajes_percentiles['presion']),       // Percentil (0-100)
    'motivacion'   => array_values($puntajes_percentiles['motivacion']),    // Percentil (0-100)
    'diario'       => array_values($puntajes_percentiles['diario'])         // Percentil (0-100)
];

/*****************************/
// CALCULO DE ESTENES 16PF
/*****************************/

//Incluimos el archivo donde se toene la logica de conversion de la prueba 16PF
include("estenes_16pf.php");
$sql_respuestas16 = "SELECT factor, SUM(puntos) AS puntaje_bruto
    FROM respuestas_16pf r16
    JOIN opciones_16pf o16 ON r16.id_opcion = o16.id
    JOIN  evaluacion_16pf e16 ON o16.id = e16.id
    JOIN preguntas_16pf p16 ON r16.id_pregunta = p16.id
    WHERE id_usuario = ?
    GROUP BY factor";

$sql_respuestas16_consult = mysqli_prepare($conn, $sql_respuestas16);
mysqli_stmt_bind_param($sql_respuestas16_consult, "i", $id_usuario);
mysqli_stmt_execute($sql_respuestas16_consult);
$result_respuestas16 = mysqli_stmt_get_result($sql_respuestas16_consult);

//Obtener equivalencia en esten del puntaje bruto de la prueba 16PF
$estenes_16pf = [];
while ($row = mysqli_fetch_assoc($result_respuestas16)) {
    $factor = $row['factor'];
    $puntaje_bruto = (int)$row['puntaje_bruto'];
    $esten = obtener_esten($conn, $factor, $aspirante_sexo, $puntaje_bruto);
    $estenes_16pf[$factor] = $esten;
}

//Ordenar factores para mantener congruencia con las graficas
$orden_factores_16pf = ['A', 'B', 'C', 'E', 'F', 'G', 'H', 'I', 'L', 'M', 'N', 'O', 'Q1', 'Q2', 'Q3', 'Q4'];

$estenes_ordenados = [];
foreach ($orden_factores_16pf as $f) {
    $estenes_ordenados[$f] = $estenes_16pf[$f] ?? 0;
}

$factores_desc = [
    'A'  => 'Reservado / Abierto',
    'B'  => 'Razonamiento concreto / abstracto',
    'C'  => 'Inestabilidad / Estabilidad emocional',
    'E'  => 'Sumiso / Dominante',
    'F'  => 'Prudente / Impulsivo',
    'G'  => 'Despreocupado / Escrupuloso',
    'H'  => 'Tímido / Espontáneo',
    'I'  => 'Racional / Emocional',
    'L'  => 'Confiado / Suspicaz',
    'M'  => 'Práctico / Soñador',
    'N'  => 'Sencillo / Astuto',
    'O'  => 'Seguro / Inseguro',
    'Q1' => 'Tradicionalista / Innovador',
    'Q2' => 'Dependencia del grupo / Autosuficiente',
    'Q3' => 'Desinhibido / Controlado',
    'Q4' => 'Tranquilo / Tensionado'
];


$chartData['estenes_16pf'] = $estenes_16pf;

/*****************************/
// FACTORES DE SEGUNDO ORDEN 16PF
/*****************************/
/*
    Incluimos el archivo que contiene la logica para obtener la informacion para graficar
    los factores de segundo orden
*/
include("factores_segundo_orden.php");
$resultados_factores_segundo_orden = calcularFactoresSecundarios($aspirante_sexo, $estenes_16pf);
//var_dump($resultados_factores_segundo_orden);

// Mapeo para tabla 
$mapSegundoOrden = [
    'An' => ['key' => 'Ansiedad',       'desc' => 'Baja/Alta Ansiedad'],
    'Ex' => ['key' => 'Extroversion',   'desc' => 'Introversión/Extraversión'],
    'So' => ['key' => 'Tenacidad',      'desc' => 'Baja/Alta Tenacidad'],
    'In' => ['key' => 'Independencia',  'desc' => 'Dependencia/Independencia'],
];

$datosSegundoOrden = [];
foreach ($mapSegundoOrden as $abbr => $info) {
    $datosSegundoOrden[] = $resultados_factores_segundo_orden[$info['key']]['resultado'] ?? 0;
}


$factores2 = [
    'An' => ['nombre' => 'Ansiedad',           'valor' => round($resultados_factores_segundo_orden['Ansiedad']['resultado'], 1)],
    'Ex' => ['nombre' => 'Extroversion',    'valor' => round($resultados_factores_segundo_orden['Extroversion']['resultado'], 1)],
    'So' => ['nombre' => 'Tenacidad',     'valor' => round($resultados_factores_segundo_orden['Tenacidad']['resultado'], 1)],
    'In' => ['nombre' => 'Independencia',    'valor' => round($resultados_factores_segundo_orden['Independencia']['resultado'], 1)],
];


$interpretaciones = [];
foreach ($estenes_ordenados as $factor => $esten) {

    $nivel = obtener_nivel($esten);
    $descripcion = obtener_descripcion($conn, $factor, $nivel);

    $interpretaciones[$factor] = [
        'esten' => $esten,
        'nivel' => $nivel,
        'descripcion' => $descripcion
    ];
}


?>

<body>
    <div class="container-fluid">
        <div class="row p-2">

            <div class="col-lg-1 col-md-12 col-sm-12 p-2">
                <div class="text-center">
                    <a href="panel_admin.php" class="d-inline-block">
                        <img src="img/logo.png"
                            class="rounded img-fluid"
                            alt="logo"
                            style="cursor: pointer;">
                    </a>
                </div>
            </div>

            <div class="col-lg-10 col-md-12 col-sm-12 ">
                <div class="row">
                    <div class="col-lg-12 col-md-12 col-sm-12 text-center pt-5">
                        <h2>Perfiles de estilos de comportamiento de la persona y puesto</h2>
                    </div>
                    <div class="col-lg-12 d-flex justify-content-center pt-3">
                        <div class="datos w-100" style="max-width:600px;">

                            <div class="row mb-2">
                                <div class="col-4 text-end">
                                    <label class="form-label fw-normal">Nombre:</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" class="form-control"
                                        value="<?php echo $nombre_completo; ?>" readonly>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-4 text-end">
                                    <label class="form-label fw-normal">Puesto:</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" class="form-control"
                                        value="Aspirante" readonly>
                                </div>
                            </div>

                            <div class="row mb-2">
                                <div class="col-4 text-end">
                                    <label class="form-label fw-normal">Usuario:</label>
                                </div>
                                <div class="col-8">
                                    <input type="text" class="form-control"
                                        value="<?php echo $usuario_user; ?>" readonly>
                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
            <!-- Columna donde se encuetran los botones -->
            <div class="col-lg-1 col-md-12 col-sm-12" id="botones">

                <div class="row">

                    <div class="col d-flex justify-content-center pt-4">
                        <a class="Btnatras accion" onclick="history.back()" style="text-decoration: none; color: white;">
                            <div class="sign">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    viewBox="0 0 16 16">
                                    <path fill-rule="evenodd"
                                        d="M15 8a.5.5 0 0 1-.5.5H3.707l3.147 3.146a.5.5 0 0 1-.708.708l-4-4a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L3.707 7.5H14.5A.5.5 0 0 1 15 8z" />
                                </svg>
                            </div>
                        </a>
                    </div>


                    <div class="col d-flex justify-content-center pt-4 order-lg-last">
                        <a class="Btnpdf accion" onclick='pdf(<?php echo json_encode($nombre_completo); ?>)' id="downloadPdf" style="text-decoration: none; color: white;">
                            <div class="sign"><svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" class="bi bi-filetype-pdf" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M14 4.5V14a2 2 0 0 1-2 2h-1v-1h1a1 1 0 0 0 1-1V4.5h-2A1.5 1.5 0 0 1 9.5 3V1H4a1 1 0 0 0-1 1v9H2V2a2 2 0 0 1 2-2h5.5zM1.6 11.85H0v3.999h.791v-1.342h.803q.43 0 .732-.173.305-.175.463-.474a1.4 1.4 0 0 0 .161-.677q0-.375-.158-.677a1.2 1.2 0 0 0-.46-.477q-.3-.18-.732-.179m.545 1.333a.8.8 0 0 1-.085.38.57.57 0 0 1-.238.241.8.8 0 0 1-.375.082H.788V12.48h.66q.327 0 .512.181.185.183.185.522m1.217-1.333v3.999h1.46q.602 0 .998-.237a1.45 1.45 0 0 0 .595-.689q.196-.45.196-1.084 0-.63-.196-1.075a1.43 1.43 0 0 0-.589-.68q-.396-.234-1.005-.234zm.791.645h.563q.371 0 .609.152a.9.9 0 0 1 .354.454q.118.302.118.753a2.3 2.3 0 0 1-.068.592 1.1 1.1 0 0 1-.196.422.8.8 0 0 1-.334.252 1.3 1.3 0 0 1-.483.082h-.563zm3.743 1.763v1.591h-.79V11.85h2.548v.653H7.896v1.117h1.606v.638z" />
                                </svg></div>
                        </a>
                    </div>

                </div>
            </div>

        </div>

        <!-- Tabs -->
        <div class="container-fluid px-4">

            <ul class="nav nav-tabs tabs-soft" id="gestionTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="cleaver-tab"
                        data-bs-toggle="tab" data-bs-target="#tab-cleaver"
                        type="button" role="tab" aria-controls="tab-cleaver" aria-selected="true">
                        <i class="bi bi-ui-checks-grid me-1"></i> Cleaver
                    </button>
                </li>

                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="pf16-tab"
                        data-bs-toggle="tab" data-bs-target="#tab-16pf"
                        type="button" role="tab" aria-controls="tab-16pf" aria-selected="false">
                        <i class="bi bi-journal-text me-1"></i> 16PF
                    </button>
                </li>
            </ul>

            <div class="tab-content tabs-soft-content" id="gestionTabsContent">

                <!-- TAB CLEAVER -->
                <div class="tab-pane fade show active pt-3" id="tab-cleaver" role="tabpanel" aria-labelledby="cleaver-tab">
                    <div class="container my-4">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="fw-bold mb-0">Gráficas de Factores de Comportamiento</h4>
                        </div>

                        <div class="row p-2 gy-4 align-items-stretch justify-content-center text-center">

                            <div class="col-lg-3 col-md-6 col-sm-12">
                                <div class="card grafica-card">
                                    <div class="grafica-box">
                                        <canvas id="graficaHumano"></canvas>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-12">
                                <div class="card grafica-card">
                                    <div class="grafica-box">
                                        <canvas id="graficaDiario"></canvas>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-12">
                                <div class="card grafica-card">
                                    <div class="grafica-box">
                                        <canvas id="graficaMotivacion"></canvas>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-3 col-md-6 col-sm-12">
                                <div class="card grafica-card">
                                    <div class="grafica-box">
                                        <canvas id="graficaPresion"></canvas>
                                    </div>
                                </div><br>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 16PF -->
                <div class="tab-pane fade pt-3" id="tab-16pf" role="tabpanel" aria-labelledby="pf16-tab">
                    <div class="container my-4">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="fw-bold mb-0">Gráficas de Rasgos de Personalidad</h4>
                        </div>
                        <div class="row g-3 align-items-stretch">

                            <!-- TABLA (izquierda en lg, arriba en móvil) -->
                            <div class="col-12 col-lg-4">
                                <div class="card shadow-lg bg-body-tertiary rounded border border-light border-3 rounded-4 table-card">
                                    <div class="card-body p-2">
                                        <div class="table-responsive">
                                            <table class="table table-bordered border-dark text-center mb-0">
                                                <tbody>
                                                    <thead>
                                                        <tr style="background:#f0f0f0;">
                                                            <th>Factor</th>
                                                            <th>Descripción</th>
                                                            <th>Esten</th>
                                                        </tr>
                                                    </thead>
                                                <tbody>
                                                    <?php foreach ($estenes_16pf as $factor => $esten): ?>
                                                        <tr>
                                                            <td style="text-align:center;"><strong><?= $factor ?></strong></td>
                                                            <td><?= $factores_desc[$factor] ?? '-' ?></td>
                                                            <td style="text-align:center;"><strong><?= $esten ?></strong></td>
                                                        </tr>
                                                    <?php endforeach; ?>
                                                </tbody>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-lg-8">
                                <div class="card shadow-lg bg-body-tertiary rounded border border-light border-3 rounded-4 chart-card">
                                    <div class="card-body">
                                        <div class="chart-wrap">
                                            <canvas id="grafica16pf"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                        <hr class="my-4">

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h4 class="fw-bold mb-0">Factores de segundo orden</h4>
                        </div>

                        <div class="row g-3 align-items-stretch">

                            <!-- TABLA 2º ORDEN -->
                            <div class="col-12 col-lg-5">
                                <div class="card shadow-lg bg-body-tertiary rounded border border-light border-3 rounded-4 table-card">
                                    <div class="card-body p-2">
                                        <div class="table-responsive">
                                            <table class="table table-bordered border-dark text-center mb-0">
                                                <thead>
                                                    <tr style="background:#f0f0f0;">
                                                        <th>Factor</th>
                                                        <th>Descripción</th>
                                                        <th>Valor</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php $i = 0; ?>
                                                    <?php foreach ($mapSegundoOrden as $abbr => $info): ?>
                                                        <tr>
                                                            <td><strong><?= $abbr ?></strong></td>
                                                            <td><?= $info['desc'] ?></td>
                                                            <td><strong><?= round($datosSegundoOrden[$i], 1) ?></strong></td>
                                                        </tr>
                                                        <?php $i++; ?>
                                                    <?php endforeach; ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- GRÁFICA 2º ORDEN -->
                            <div class="col-12 col-lg-7">
                                <div class="card shadow-lg bg-body-tertiary rounded border border-light border-3 rounded-4 chart-card h-100">
                                    <div class="card-body">
                                        <div class="chart-wrap" style="height: 50vh; min-height: 280px;">
                                            <canvas id="grafica16pf2"></canvas>
                                        </div>
                                    </div>
                                </div>
                            </div>


                        </div>

                    </div>

                    <div class="container-fluid">
                        <div class="table-responsive-sm">
                            <table class="table table-bordered border-dark caption-top text-center table-light">
                                <caption class="fw-bold fs-4">Interpretación de resultados</caption>
                                <thead>
                                    <tr style="background:#f0f0f0;">
                                        <th>Factor</th>
                                        <th>Esten</th>
                                        <th>Descripción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($interpretaciones as $factor => $data): ?>
                                        <tr>
                                            <td><?= $factor ?></td>
                                            <td><?= $data['esten'] ?></td>
                                            <td><?= $data['descripcion'] ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>

    </div>

    <div id="pdf-canvases" style="position:absolute; left:-10000px; top:-10000px;">

    <!-- CLEAVER -->
    <canvas id="pdf_graficaHumano" width="1200" height="600"></canvas>
    <canvas id="pdf_graficaDiario" width="1200" height="600"></canvas>
    <canvas id="pdf_graficaMotivacion" width="1200" height="600"></canvas>
    <canvas id="pdf_graficaPresion" width="1200" height="600"></canvas>

    <!-- 16PF -->
    <canvas id="pdf_grafica16pf" width="1400" height="600"></canvas>

    <!-- 16PF 2º orden -->
    <canvas id="pdf_grafica16pf2" width="1200" height="600"></canvas>

</div
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/generar_pdf.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", () => {

        const dataPHP = <?= json_encode($chartData) ?>;

        const labels = ['D', 'I', 'S', 'C'];
        const referencia = [40, 30, 80, 70];

        // Colores para cada tipo de gráfica
        const colores = {
            factorHumano: {
                linea: '#7f868d',
                punto: '#ce2929',
                puntoHover: '#4178BE'
            },
            diario: {
                linea: '#7f868d',
                punto: '#70AD47',
                puntoHover: '#5A8C38'
            },
            motivacion: {
                linea: '#7f868d',
                punto: '#5B9BD5',
                puntoHover: '#4178BE'
            },
            presion: {
                linea: '#7f868d',
                punto: '#FFC000',
                puntoHover: '#D9A200'
            }
        };

        function crearGraficaLinea(id, titulo, datos, tipoGrafica = 'percentil', colorKey = 'factorHumano') {
            const ctx = document.getElementById(id);
            if (!ctx) return;

            const color = colores[colorKey];

            // Configuración del eje Y (todas las gráficas usan escala 0-100)
            const yAxisConfig = {
                min: 0,
                max: 100,
                ticks: {
                    stepSize: 10,
                    font: {
                        size: 11,
                        family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif"
                    },
                    color: '#666'
                },
                grid: {
                    color: '#E5E5E5',
                    lineWidth: 1
                },
                border: {
                    display: false
                }
            };

            new Chart(ctx, {
                type: "line",
                data: {
                    labels: labels,
                    datasets: [{
                        label: titulo,
                        data: datos,
                        tension: 0, // Línea recta
                        borderWidth: 2,
                        borderColor: color.linea,
                        backgroundColor: color.linea,
                        pointRadius: 6,
                        pointHoverRadius: 8,
                        pointBackgroundColor: color.punto,
                        pointBorderColor: '#FFFFFF',
                        pointBorderWidth: 2,
                        pointHoverBackgroundColor: color.puntoHover,
                        pointHoverBorderColor: '#FFFFFF',
                        pointHoverBorderWidth: 2,
                        fill: false
                    }
                ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            min: 0,
                            max: 100,
                            ticks: {
                                stepSize: 10,
                                autoSkip: false,
                                callback: value => value,
                                font: {
                                    size: 8
                                },
                                color: '#666'
                            },
                            grid: {
                                color: '#DADADA'
                            },
                            border: {
                                display: false
                            }
                        },
                        x: {
                            ticks: {
                                font: {
                                    size: 12,
                                    family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif",
                                    weight: '500'
                                },
                                color: '#333'
                            },
                            grid: {
                                display: false
                            },
                            border: {
                                display: false
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            align: 'start',
                            labels: {
                                font: {
                                    size: 12,
                                    family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif"
                                },
                                color: '#333',
                                usePointStyle: true,
                                pointStyle: 'circle',
                                padding: 15,
                                boxWidth: 8,
                                boxHeight: 8
                            }
                        },
                        tooltip: {
                            enabled: true,
                            backgroundColor: 'rgba(0, 0, 0, 0.8)',
                            titleFont: {
                                size: 13,
                                family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif"
                            },
                            bodyFont: {
                                size: 12,
                                family: "'Segoe UI', Tahoma, Geneva, Verdana, sans-serif"
                            },
                            padding: 12,
                            cornerRadius: 6,
                            displayColors: true,
                            callbacks: {
                                label: function(context) {
                                    let label = context.dataset.label || '';
                                    if (label) {
                                        label += ': ';
                                    }
                                    // Mostrar según el tipo de gráfica
                                    if (tipoGrafica === 'porcentaje') {
                                        label += context.parsed.y + '%';
                                    } else {
                                        label += context.parsed.y + '° percentil';
                                    }
                                    return label;
                                }
                            }
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    }
                }
            });
        }

        // GRÁFICAS

        // Factor Humano: porcentaje (0-100%) ---> tabla de referencia
        crearGraficaLinea(
            'graficaHumano',
            'Factor Humano de Referencia (FH)',
            referencia,
            'porcentaje',
            'factorHumano'
        );

        // Comportamiento Diario: percentil 
        crearGraficaLinea(
            'graficaDiario',
            'Comportamiento Diario (T)',
            dataPHP.diario,
            'percentil',
            'diario'
        );

        // Motivación: percentil 
        crearGraficaLinea(
            'graficaMotivacion',
            'Motivación (M)',
            dataPHP.motivacion,
            'percentil',
            'motivacion'
        );

        // Conducta bajo Presión: percentil 
        crearGraficaLinea(
            'graficaPresion',
            'Conducta Bajo Presión (L)',
            dataPHP.presion,
            'percentil',
            'presion'
        );

    });
</script>

<script>
    const factores = <?= json_encode(array_keys($estenes_16pf)) ?>;
    const estenes = <?= json_encode(array_values($estenes_16pf)) ?>;

    // Colores por rango
    const colores16pf = estenes.map(valor => {
        if (valor <= 3) return 'green';
        if (valor >= 8) return 'red';
        return 'blue';
    });

    const ctx16pf = document.getElementById('grafica16pf');

    window.chart16pf = new Chart(ctx16pf, {
        type: 'line',
        data: {
            labels: factores,
            datasets: [{
                label: 'Perfil 16PF',
                data: estenes,
                borderColor: '#b0b0b0',
                backgroundColor: '#b0b0b0',
                tension: 0,
                fill: false,
                pointRadius: 3,
                pointBackgroundColor: colores16pf,
                pointBorderColor: colores16pf,
                pointBorderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: true,
            aspectRatio: 2.5,
            devicePixelRatio: 2,
            onResize: function(chart, size) {
                //console.log('16PF resized:', size.width, 'x', size.height);
            },
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    padding: 12,
                    cornerRadius: 6
                }
            },
            scales: {
                y: {
                    min: 1,
                    max: 10,
                    ticks: {
                        stepSize: 1,
                        font: {
                            size: 12
                        }
                    },
                    title: {
                        display: true,
                        text: 'Esten',
                        font: {
                            size: 13,
                            weight: 'bold'
                        }
                    },
                    grid: {
                        color: '#e0e0e0'
                    }
                },
                x: {
                    ticks: {
                        font: {
                            size: 12
                        }
                    },
                    title: {
                        display: true,
                        text: 'Factores',
                        font: {
                            size: 13,
                            weight: 'bold'
                        }
                    },
                    grid: {
                        display: false
                    }
                }
            }
        },
        plugins: [{
            id: 'customCanvasBackgroundColor',
            beforeDraw: (chart) => {
                const ctx = chart.canvas.getContext('2d');
                ctx.save();
                ctx.globalCompositeOperation = 'destination-over';
                ctx.fillStyle = 'white';
                ctx.fillRect(0, 0, chart.width, chart.height);
                ctx.restore();
            }
        }]
    });

    document.getElementById('pf16-tab').addEventListener('shown.bs.tab', function(e) {
        console.log('Tab 16PF activado, forzando resize...');
        setTimeout(() => {
            if (window.chart16pf) {
                window.chart16pf.resize();
                //console.log('16PF redimensionado');
            }
        }, 100);
    });

    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(() => {
            if (window.chart16pf && document.getElementById('pf16-tab').classList.contains('active')) {
                window.chart16pf.resize();
                //console.log('16PF redimensionado por resize window');
            }
        }, 250);
    });
</script>

<script>
    //Informacion que recibe el PDF
    window.__PDF_DATA__ = {
        nombre: <?= json_encode($nombre_completo) ?>,
        usuario: <?= json_encode($usuario_user) ?>,
        puesto: "Aspirante",
        estenes16: <?= json_encode($estenes_ordenados) ?>,
        desc16: <?= json_encode($factores_desc) ?>,
        sexo: <?= json_encode($aspirante_sexo) ?>,
        factores2: <?= json_encode($factores2) ?>,
        interpretaciones16: <?= json_encode($interpretaciones) ?>
    };
</script>

<script>
    const labels16pf2 = <?= json_encode(array_keys($mapSegundoOrden)) ?>; // 'An','Ex','So','In'
    const data16pf2 = <?= json_encode($datosSegundoOrden) ?>; // valores de segundo orden
    const coloresSegundoOrden = {
        An: '#ef4444',
        Ex: '#22c55e',
        So: '#3b82f6',
        In: '#a855f7'
    };

    const ctx16pf2 = document.getElementById('grafica16pf2');

    window.chart16pf2 = new Chart(ctx16pf2, {
        type: 'line',
        data: {
            labels: labels16pf2,
            datasets: [{
                label: 'Factores de segundo orden',
                data: data16pf2,
                tension: 0,
                borderWidth: 2,
                borderColor: '#b0b0b0',
                backgroundColor: '#b0b0b0',
                fill: false,
                pointRadius: 5,
                pointBorderWidth: 2,
                pointBackgroundColor: labels16pf2.map(l => coloresSegundoOrden[l]),
                pointBorderColor: '#ffffff'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    min: 1,
                    max: 10,
                    ticks: {
                        stepSize: 1
                    },
                    title: {
                        display: true,
                        text: 'Escala',
                        font: {
                            size: 13,
                            weight: 'bold'
                        }
                    },
                    grid: {
                        color: '#e0e0e0'
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    title: {
                        display: true,
                        text: 'Factores de Segundo Orden',
                        font: {
                            size: 13,
                            weight: 'bold'
                        }
                    }
                }
            }
        }
    });

    document.getElementById('pf16-tab').addEventListener('shown.bs.tab', function() {
        setTimeout(() => {
            if (window.chart16pf2) window.chart16pf2.resize();
        }, 100);
    });

    let resizeTimeout16pf2;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout16pf2);
        resizeTimeout16pf2 = setTimeout(() => {
            if (window.chart16pf2 && document.getElementById('pf16-tab').classList.contains('active')) {
                window.chart16pf2.resize();
            }
        }, 250);
    });
</script>


</html>