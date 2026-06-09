<!--
    ****prueba16pf.php***
    Página de la prueba 16PF, donde el aspirante responde las preguntas.
    Solo accesible para usuarios con rol 'aspirante' que no hayan realizado la prueba.
    Esta prueba contiene un temporizador de 60 minutos que es controlado por JavaScript y
    deshabilita el botón de envío al agotarse el tiempo.
    Al enviar la prueba, las respuestas se envían a 'guardar_respuestas_16pf.php' para su procesamiento,
    mediante el listener del botón 'submit'.
    -->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/prueba16pf.css">
    <link rel="icon" href="img/icoc.png" type="image/x-icon">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <title>Prueba 2</title>
    <style>
        #temporizador {
            position: fixed;
            top: 5rem;
            right: 10px;
            left: auto;

            background: #222;
            color: #fff;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 16px;
            z-index: 9999;

            display: inline-flex;
            align-items: center;
            gap: 6px;
            width: fit-content;
            white-space: nowrap;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .25);
        }

        #tiempo-restante {
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }
    </style>
</head>

<body>
    <?php
    session_start();

    if (!isset($_SESSION['login']) || $_SESSION['rol'] !== 'aspirante') {
        header("Location: index.php");
        exit;
    }
    ?>
    <?php
    /*
        Conexión a la base de datos y obtención de preguntas y opciones de la prueba 16PF
        Esta consulta obtiene las preguntas activas junto con sus opciones que estan contenidos 
        en sus respectivas tablas.
    */
    include 'conexion.php';

    $sql_16pf = "SELECT p.id as id_pregunta, p.pregunta, p.orden, p.factor, o.id as id_opcion, o.texto_opcion, e.puntos
        FROM preguntas_16pf p
        JOIN opciones_16pf o ON p.id = o.id_pregunta
        LEFT JOIN evaluacion_16pf e ON o.id = e.id_opcion AND p.id = e.id_pregunta
        WHERE p.activo = 1
        ORDER BY p.orden, o.id";

    $resultado_16pf = mysqli_query($conn, $sql_16pf);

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

    $id_usuario = $_SESSION['id_usuario'];

    // Verificar si el usuario ya ha realizado la prueba 16PF
    $sql = "SELECT 16pf_realizado 
        FROM usuarios 
        WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_usuario);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $data = mysqli_fetch_assoc($result);


    // Si ya realizó la prueba, redirigir al panel con mensaje de bloqueo
    if ($data && (int)$data['16pf_realizado'] === 1) {
        $_SESSION['alerta_bloqueo'] = [
            'icono'   => 'warning',
            'titulo'  => 'Prueba ya realizada',
            'mensaje' => 'Ya completaste esta prueba. No puedes volver a responderla.'
        ];
        header("Location: panel_aspirante.php");
        exit;
    }
    ?>
    <div class="container-fluid min-vh-100 d-flex flex-column">
        <div class="row p-3 align-items-center mb-2">
            <div class="col-12">

                <div class="d-flex flex-column flex-md-row align-items-center justify-content-between ">

                    <!-- Logo -->
                    <div class="d-flex align-items-center">
                        <img src="img/logo.png" class="img-fluid" alt="logo" style="max-width: 120px;">
                    </div>

                    <!-- Título -->
                    <div class="text-center flex-grow-1">
                        <h1 class="mb-0 fs-3 fs-md-2">Prueba 2</h1>
                        <h4 class="mb-3 fs-6 fs-md-5">Save Company</h4>
                    </div>

                    <div>
                        <a href="mailto:vinculacion@savestudiomx.com"
                            class="btn btn-outline-primary d-inline-flex align-items-center gap-2">
                            <i class="bi bi-envelope-fill"></i>
                            Dudas
                        </a>
                    </div>

                </div>

            </div>
        </div>
        <div class="container mt-4 mb-4">
            <div class="row justify-content-center">
                <div class="col-lg-10">

                    <div class="card shadow-sm">
                        <div class="card-body">

                            <h5 class="fw-bold mb-3">Instrucciones</h5>

                            <p class="mb-2 text-justify">
                                Este cuadernillo contiene un total de <strong>187 preguntas</strong>, cuyo propósito es
                                conocer sus <strong>actitudes e intereses</strong>. No existen respuestas correctas o incorrectas,
                                ya que cada persona puede tener distintos puntos de vista.
                            </p>

                            <p class="mb-2 text-justify">
                                Para obtener resultados más precisos, es importante que responda con
                                <strong>sinceridad y exactitud</strong>. Le recomendamos contestar con lo primero que
                                se le venga a la mente, sin analizar demasiado cada pregunta.
                            </p>

                            <p class="mb-2 text-justify">
                                Inicie respondiendo las <strong>preguntas de ensayo</strong> que aparecen al inicio.
                                Si presenta alguna dificultad con ellas, por favor notifíquelo.
                            </p>

                            <p class="mb-2 text-justify">
                                Cada pregunta cuenta con <strong>tres posibles respuestas</strong>.
                                Revise los ejemplos y marque su respuesta en el apartado correspondiente.
                            </p>

                            <p class="mb-2 text-justify">La letra (B) indica por lo general, que usted está dudando acerca de lo que se le plantea.
                                Hemos puesto varias frases y palabras distintas dentro de esta letra, pero todas tienen ese mismo significado.</p>

                            <p class="mb-2 text-justify"> En el <strong>último ejemplo</strong> hay una respuesta correcta: gatito. En el cuadernillo hay unas cuantas preguntas como ésta.</p>

                            <p class="fw-bold text-danger mb-0">
                                Es fundamental que lea cuidadosamente las instrucciones y las siga correctamente
                                antes de comenzar la prueba.
                            </p>

                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="container my-4">
            <div class="container mt-4">
                <div class="row">

                    <!-- EJEMPLO 1 -->
                    <div class="col-md-6 mb-4">
                        <div class="card factor-card border-secondary shadow-sm h-100">
                            <div class="card-body">

                                <div class="d-flex align-items-center mb-3">
                                    <div class="factor-number me-3">Ej</div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Ejemplo</h6>
                                        <small class="text-muted">Prueba 2</small>
                                    </div>
                                </div>

                                <p>Me gusta ver los juegos deportivos entre equipos:</p>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" name="pregunta1_ejemplo" type="radio">
                                    <label class="form-check-label">A. Sí</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" name="pregunta1_ejemplo" type="radio">
                                    <label class="form-check-label">B. En ocasiones</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" name="pregunta1_ejemplo" type="radio">
                                    <label class="form-check-label">C. No</label>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- EJEMPLO 2 -->
                    <div class="col-md-6 mb-4">
                        <div class="card factor-card border-secondary shadow-sm h-100">
                            <div class="card-body">

                                <div class="d-flex align-items-center mb-3">
                                    <div class="factor-number me-3">Ej</div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Ejemplo</h6>
                                        <small class="text-muted">Prueba 2</small>
                                    </div>
                                </div>

                                <p>Prefiero a la gente que es:</p>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" name="pregunta2_ejemplo" type="radio">
                                    <label class="form-check-label">A. Reservada</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" name="pregunta2_ejemplo" type="radio">
                                    <label class="form-check-label">B. Intermedia</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" name="pregunta2_ejemplo" type="radio">
                                    <label class="form-check-label">C. Hace amigos rápidamente</label>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card factor-card border-secondary shadow-sm h-100">
                            <div class="card-body">

                                <div class="d-flex align-items-center mb-3">
                                    <div class="factor-number me-3">Ej</div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Ejemplo</h6>
                                        <small class="text-muted">Prueba 2</small>
                                    </div>
                                </div>

                                <p>El dinero no trae la felicidad:</p>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" name="pregunta3_ejemplo" type="radio">
                                    <label class="form-check-label">A. Sí (cierto)</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" name="pregunta3_ejemplo" type="radio">
                                    <label class="form-check-label">B. Intermedio</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" name="pregunta3_ejemplo" type="radio">
                                    <label class="form-check-label">C. No (falso)</label>
                                </div>

                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-4">
                        <div class="card factor-card border-secondary shadow-sm h-100">
                            <div class="card-body">

                                <div class="d-flex align-items-center mb-3">
                                    <div class="factor-number me-3">Ej</div>
                                    <div>
                                        <h6 class="mb-0 fw-bold">Ejemplo</h6>
                                        <small class="text-muted">Prueba 2</small>
                                    </div>
                                </div>

                                <p>Mujer es a niña como gato es a:</p>

                                <div class="form-check mb-2">
                                    <input class="form-check-input" name="pregunta4_ejemplo" type="radio">
                                    <label class="form-check-label">A. Gatito</label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" name="pregunta4_ejemplo" type="radio">
                                    <label class="form-check-label">B. Perro</label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" name="pregunta4_ejemplo" type="radio">
                                    <label class="form-check-label">C. Niño</label>
                                </div>

                            </div>
                        </div>
                    </div>

                </div>
            </div>



            <hr>

            <div class="text-center flex-grow-1 mb-4">
                <h1 class="mb-0 fs-3 fs-md-2">Prueba 2</h1>
                <h4 class="mb-0 fs-6 fs-md-5">Inicio</h4>
            </div>

            <div class="container mb-4">
                <div class="row justify-content-center">
                    <div class="col-lg-10">

                        <div class="card shadow-sm border-warning">
                            <div class="card-body">

                                <h5 class="fw-bold mb-3 text-warning">
                                    Indicaciones importantes antes de comenzar
                                </h5>

                                <ol class="mb-0">
                                    <li class="mb-3 text-justify">
                                        No se le pide que medite sus respuestas. Proporcione la
                                        <strong>primera respuesta</strong> que le venga a la mente de forma natural.
                                        Aunque las preguntas son breves y no siempre incluyen toda la información
                                        deseada, procure responder a un ritmo aproximado de
                                        <strong>cinco respuestas por minuto</strong>, lo que le permitirá concluir
                                        la prueba en un tiempo estimado de <strong>30 a 35 minutos</strong>.
                                    </li>

                                    <li class="mb-3 text-justify">
                                        Trate de <strong>no elegir la opción central (letra b)</strong>, ya que
                                        representa indecisión o duda, salvo cuando realmente le sea imposible
                                        identificarse con alguna otra alternativa.
                                    </li>

                                    <li class="mb-3 text-justify">
                                        Asegúrese de <strong>no omitir ninguna pregunta</strong>.
                                        Algunas pueden no ajustarse completamente a su situación o parecerle
                                        demasiado personales; sin embargo, recuerde que sus respuestas serán
                                        tratadas con <strong>estricta confidencialidad</strong> por un profesional.
                                        La prueba no busca respuestas específicas, sino la evaluación integral
                                        del conjunto, por lo que se califica mediante una plantilla especializada.
                                    </li>

                                    <li class="mb-0 text-justify">
                                        Responda con la <strong>mayor honestidad posible</strong>.
                                        Evite seleccionar respuestas que considere “socialmente aceptables”
                                        con el propósito de causar una buena impresión.
                                    </li>
                                </ol>

                            </div>
                        </div>

                    </div>
                </div>
            </div>


            <form method="POST" id="Form16PF" action="guardar_respuestas_16pf.php">

                <div class="container mt-5">
                    <div class="row">

                        <?php foreach ($pf16 as $id_pregunta => $pregunta): ?>
                            <div class="col-md-6 mb-4">

                                <div class="card factor-card shadow-sm h-100">
                                    <div class="card-body">

                                        <!-- Header -->
                                        <div class="d-flex align-items-center mb-3">
                                            <div class="factor-number me-3">
                                                <?= (int)$pregunta['orden'] ?>
                                            </div>
                                            <div>
                                                <h6 class="mb-0 fw-bold">
                                                    Pregunta <?= (int)$pregunta['orden'] ?>
                                                </h6>
                                                <small class="text-muted">Prueba 2</small>
                                            </div>
                                        </div>

                                        <!-- Texto pregunta -->
                                        <p class="mb-3">
                                            <?= htmlspecialchars($pregunta['pregunta']) ?>
                                        </p>

                                        <!-- Opciones -->
                                        <?php foreach ($pregunta['opciones'] as $i => $op): ?>
                                            <div class="form-check mb-2">
                                                <input
                                                    class="form-check-input"
                                                    type="radio"
                                                    name="respuestas[<?= (int)$id_pregunta ?>]"
                                                    id="p<?= (int)$id_pregunta ?>_<?= (int)$op['id_opcion'] ?>"
                                                    value="<?= (int)$op['id_opcion'] ?>"
                                                    <?= $i === 0 ? 'required' : '' ?>>
                                                <label
                                                    class="form-check-label"
                                                    for="p<?= (int)$id_pregunta ?>_<?= (int)$op['id_opcion'] ?>">
                                                    <?= chr(65 + $i) ?>. <?= htmlspecialchars($op['texto']) ?>
                                                </label>
                                            </div>
                                        <?php endforeach; ?>

                                    </div>
                                </div>

                            </div>
                        <?php endforeach; ?>

                    </div>
                    <!--
                    <button
                        type="button"
                        class="btn btn-warning me-2"
                        onclick="autoResponder16PF('aleatorio')">
                        Autoresponder 16PF (pruebas)
                    </button>
                                        -->

                    <div class="text-end mt-4">
                        <button type="submit" id="btn-submit" class="btn btn-success px-4">
                            Enviar respuestas
                        </button>
                    </div>

                </div>

            </form>


        </div>
        <div id="temporizador">
            Tiempo restante: <span id="tiempo-restante"> 00:00</span>
        </div>


    </div>

</body>

<script>
    setInterval(() => {
        fetch('keepalive.php', {
            method: 'POST',
            credentials: 'same-origin'
        });
    }, 60000);
</script>

<script>
    //Sweet Alert para envio de preguntas, procesar envio
    document.getElementById('Form16PF').addEventListener('submit', function() {
        Swal.fire({
            title: 'Enviando prueba...',
            html: 'Por favor espera un momento',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });
    });
</script>

<script>
    // Temporizador de 60 minutos para la prueba 16PF
    document.addEventListener("DOMContentLoaded", () => {
        let duracionMinutos = 60;
        let tiempoRestante = duracionMinutos * 60; // segundos
        let advertenciaMostrada = false;

        // Elementos del DOM
        const tiempoSpan = document.getElementById('tiempo-restante');
        const btnSubmit = document.getElementById('btn-submit');

        let timerInterval = null;

        function actualizarTemporizador() {
            // Render
            const minutos = Math.floor(tiempoRestante / 60);
            const segundos = tiempoRestante % 60;

            if (tiempoSpan) {
                tiempoSpan.textContent =
                    `${String(minutos).padStart(2, '0')}:${String(segundos).padStart(2, '0')}`;
            }

            // Alerta cuando queden 5:00
            if (tiempoRestante === 300 && !advertenciaMostrada) {
                advertenciaMostrada = true;

                if (typeof Swal !== "undefined") {
                    Swal.fire({
                        title: '¡Atención!',
                        text: 'Solo te quedan 5 minutos para terminar.',
                        icon: 'warning',
                        confirmButtonText: 'Ok',
                        confirmButtonColor: '#d33'
                    });
                } else {
                    alert('¡Atención! Solo te quedan 5 minutos para terminar.');
                }
            }

            // Tiempo agotado
            if (tiempoRestante <= 0) {
                clearInterval(timerInterval);

                if (typeof Swal !== "undefined") {
                    Swal.fire({
                        title: 'Tiempo agotado',
                        text: 'Tu tiempo ha finalizado.',
                        icon: 'info',
                        confirmButtonText: 'Aceptar'
                    });
                } else {
                    alert('Tiempo agotado. Tu tiempo ha finalizado.');
                }

                if (btnSubmit) btnSubmit.disabled = true;
                return;
            }

            // Restar 1s al final del tick
            tiempoRestante--;
        }

        // Pintar de inmediato y luego cada segundo
        actualizarTemporizador();
        timerInterval = setInterval(actualizarTemporizador, 1000);
    });
</script>
<script>
    function autoResponder16PF(modo = 'aleatorio') {
        const radios = document.querySelectorAll(
            'input[type="radio"][name^="respuestas["]'
        );

        const grupos = {};

        radios.forEach(radio => {
            if (!grupos[radio.name]) {
                grupos[radio.name] = [];
            }
            grupos[radio.name].push(radio);
        });

        Object.values(grupos).forEach(opciones => {

            let seleccion;

            switch (modo) {
                case 'primera': // siempre A
                    seleccion = opciones[0];
                    break;

                case 'extremos': // evita la B
                    seleccion = opciones[Math.random() < 0.5 ? 0 : opciones.length - 1];
                    break;

                default: // aleatorio
                    seleccion = opciones[Math.floor(Math.random() * opciones.length)];
            }

            seleccion.checked = true;
        });

        Swal.fire({
            icon: 'success',
            title: 'Formulario autollenado',
            text: 'Las respuestas de la prueba 16PF fueron generadas automáticamente.',
            confirmButtonText: 'OK'
        });
    }
</script>


</html>