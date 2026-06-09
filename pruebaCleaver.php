<!--
    ****pruebaCleaver.php***
    Página de la prueba Cleaver, donde el aspirante responde las preguntas.
    Solo accesible para usuarios con rol 'aspirante' que no hayan realizado la prueba.
    Esta prueba contiene un temporizador de 20 minutos que es controlado por JavaScript y
    deshabilita el botón de envío al agotarse el tiempo. La lógica de validación asegura que
    no se puedan seleccionar las mismas opciones para "más" y "menos" en cada pregunta. 
    Al enviar la prueba, las respuestas se envían a 'guardar_respuestas_cleaver.php' para su procesamiento,
    mediante el listener del botón 'submit'.
    -->

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/pruebaCleaver.css">
  <link rel="icon" href="img/icoc.png" type="image/x-icon">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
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
  <title>Prueba 1</title>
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
  include("conexion.php");
  // Obtener preguntas y opciones de la base de datos
  // Esta consulta selecciona las preguntas y las opciones almacendas en sus respectivas tablas
  $sql_cleaver = "SELECT pc.id, pc.orden, oc.id AS id_opcion, oc.texto_opcion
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
      'texto' => $fila['texto_opcion']
    ];
  }

  $id_usuario = $_SESSION['id_usuario'];

  // Verificar si el usuario ya ha realizado la prueba consultando su estado en la base de datos
  $sql = "SELECT cleaver_realizado 
        FROM usuarios 
        WHERE id = ?";

  $stmt = mysqli_prepare($conn, $sql);
  mysqli_stmt_bind_param($stmt, "i", $id_usuario);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);
  $data = mysqli_fetch_assoc($result);

  // Si ya la realizó, redirigir con alerta al panel de aspirante
  if ($data && (int)$data['cleaver_realizado'] === 1) {
    $_SESSION['alerta_bloqueo'] = [
      'icono'   => 'warning',
      'titulo'  => 'Prueba ya realizada',
      'mensaje' => 'Ya completaste esta prueba. No puedes volver a responderla.'
    ];
    header("Location: panel_aspirante.php");
    exit;
  }
  ?>
  <script>
    // Lógica de bloqueo cruzado y validación
    document.addEventListener('DOMContentLoaded', function() {

      const btnEnviar = document.getElementById('btnEnviar');

      function validarTodo() {
        let error = false;

        document.querySelectorAll('.factor-card').forEach(card => {
          // Obtener selects MÁS y MENOS de la tarjeta
          const mas = card.querySelector('.cleaver-mas');
          const menos = card.querySelector('.cleaver-menos');

          // Resetear estado de error
          card.classList.remove('cleaver-error');

          // Validar si son iguales los valores seleccionados
          if (mas && menos && mas.value && menos.value && mas.value === menos.value) {
            card.classList.add('cleaver-error');
            error = true;
          }
        });

        // Habilitar o deshabilitar el botón de envío según el estado de error
        btnEnviar.disabled = error;
      }


      // Escuchar cambios en los selects MÁS y MENOS
      document.querySelectorAll('.cleaver-mas, .cleaver-menos').forEach(select => {
        select.addEventListener('change', function() {
          const card = this.closest('.factor-card');
          const mas = card.querySelector('.cleaver-mas');
          const menos = card.querySelector('.cleaver-menos');

          // Reactivar opciones 
          mas.querySelectorAll('option').forEach(o => o.disabled = false);
          menos.querySelectorAll('option').forEach(o => o.disabled = false);

          // Bloqueo cruzado de opciones seleccionadas
          if (mas.value) {
            menos.querySelector(`option[value="${mas.value}"]`)?.setAttribute('disabled', true);
          }
          if (menos.value) {
            mas.querySelector(`option[value="${menos.value}"]`)?.setAttribute('disabled', true);
          }

          validarTodo();
        });
      });

    });
  </script>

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
            <h1 class="mb-0 fs-3 fs-md-2">Prueba 1</h1>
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
      <div class="row g-4 align-items-start">

        <!-- Columna izquierda: Instrucciones -->
        <div class="col-lg-8 col-md-7">

          <div class="card shadow-sm h-100">
            <div class="card-body">

              <h5 class="fw-bold mb-3">Instrucciones</h5>

              <p class="mb-2 text-justify">
                De cada grupo de <strong>cuatro palabras</strong>, seleccione en los recuadros de la derecha
                la opción que <strong>más</strong> describe su comportamiento en el trabajo y la que
                <strong>menos</strong> lo describe.
              </p>

              <p class="mb-2 text-justify">
                Al colocar una palabra en el recuadro <strong>(+)</strong>, está indicando que, de las cuatro opciones,
                esa es la que <strong>más</strong> lo describe en su desempeño laboral.
                Al colocar una palabra en el recuadro <strong>(–)</strong>, está indicando que esa es la que
                <strong>menos</strong> lo describe.
              </p>

              <p class="mb-2 text-justify">
                Por ejemplo, si selecciona la palabra <strong>GENTIL</strong> en el recuadro <strong>(+)</strong>,
                significa que de las cuatro opciones es la que más refleja su forma de trabajar.
                Si selecciona <strong>HUMILDE</strong> en el recuadro <strong>(–)</strong>,
                significa que es la que menos lo describe.
              </p>

              <p class="mb-2 text-justify">
                <strong>No debe repetir una misma opción</strong> en ambos recuadros,
                ya que una característica no puede ser seleccionada como más y menos al mismo tiempo.
              </p>

              <p class="fw-bold text-danger mb-0">
                Es importante que comprenda y siga cuidadosamente las instrucciones.
                Un test mal llenado será descalificado.
                Si tiene alguna duda, consulte antes de continuar.
              </p>

            </div>
          </div>

        </div>

        <!-- Columna derecha: Ejemplo -->
        <div class="col-lg-4 col-md-5">

          <div class="card factor-card border-secondary shadow-sm h-100">
            <div class="card-body">

              <!-- Header -->
              <div class="d-flex align-items-center mb-3">
                <div class="factor-number me-3">Ej</div>
                <div>
                  <h6 class="mb-0 fw-bold">Ejemplo</h6>
                  <small class="text-muted">Forma correcta de responder</small>
                </div>
              </div>

              <!-- Lista de palabras -->
              <ul class="list-unstyled mb-3">
                <li>1. Gentil</li>
                <li>2. Persuasivo</li>
                <li>3. Original</li>
                <li>4. Humilde</li>
              </ul>

              <!-- Select MÁS -->
              <div class="mb-2">
                <label class="form-label fw-medium">Más</label>
                <select class="form-select form-select-sm" disabled>
                  <option selected>Gentil</option>
                  <option>Persuasivo</option>
                  <option>Original</option>
                  <option>Humilde</option>
                </select>
              </div>

              <!-- Select MENOS -->
              <div>
                <label class="form-label fw-medium">Menos</label>
                <select class="form-select form-select-sm" disabled>
                  <option>Gentil</option>
                  <option>Persuasivo</option>
                  <option>Original</option>
                  <option selected>Humilde</option>
                </select>
              </div>

              <div class="text-end mt-3">
                <span class="badge bg-secondary">Solo ejemplo</span>
              </div>

            </div>
          </div>

        </div>


      </div>
    </div>


    <hr>

    <div class="text-center flex-grow-1">
      <h1 class="mb-0 fs-3 fs-md-2">Prueba 1</h1>
      <h4 class="mb-0 fs-6 fs-md-5">Inicio</h4>
    </div>

    <form id="cleaverForm" method="POST" action="guardar_respuestas_cleaver.php">
      <div class="container mt-5">
        <div class="row justify-content-center">

          <?php foreach ($cleaver as $id_pregunta => $pregunta): ?>
            <div class="col-md-4 mb-4">

              <div class="card factor-card shadow-sm">
                <div class="card-body">

                  <!-- Header -->
                  <div class="d-flex align-items-center mb-3">
                    <div class="factor-number me-3"><?= (int)$pregunta['orden'] ?></div>
                    <div>
                      <h6 class="mb-0 fw-bold">Pregunta <?= (int)$pregunta['orden'] ?></h6>
                      <small class="text-muted">Prueba 1</small>
                    </div>
                  </div>

                  <!-- Lista de opciones -->
                  <ul class="list-unstyled mb-3">
                    <?php foreach ($pregunta['opciones'] as $i => $op): ?>
                      <li class="mb-1">
                        <?= ($i + 1) . ". " . htmlspecialchars($op['texto']) ?>
                      </li>
                    <?php endforeach; ?>
                  </ul>

                  <!-- Select MÁS -->
                  <div class="mb-2">
                    <label class="form-label fw-medium">Más</label>
                    <select class="form-select form-select-sm cleaver-mas"
                      name="respuestas[<?= (int)$id_pregunta ?>][mas]"
                      required>
                      <option value="">Seleccionar</option>
                      <?php foreach ($pregunta['opciones'] as $op): ?>
                        <option value="<?= (int)$op['id_opcion'] ?>">
                          <?= htmlspecialchars($op['texto']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                  <!-- Select MENOS -->
                  <div>
                    <label class="form-label fw-medium">Menos</label>
                    <select class="form-select form-select-sm cleaver-menos"
                      name="respuestas[<?= (int)$id_pregunta ?>][menos]"
                      required>
                      <option value="">Seleccionar</option>
                      <?php foreach ($pregunta['opciones'] as $op): ?>
                        <option value="<?= (int)$op['id_opcion'] ?>">
                          <?= htmlspecialchars($op['texto']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>

                </div>
              </div>

            </div>
          <?php endforeach; ?>

          <div id="temporizador">
            Tiempo restante: <span id="tiempo-restante"> 00:00</span>
          </div>

          <!-- Footer -->
          <div class="col-12 d-flex justify-content-end align-items-center gap-3 mb-5">
            <small id="faltanMsg" class="text-muted"></small>

            <button id="btnEnviar" type="submit" class="btn btn-info px-4">
              Enviar
            </button>
          </div>

        </div>
      </div>
    </form>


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
  //Sweet Alert para envio de respuestas, procesar envio
  document.getElementById('cleaverForm').addEventListener('submit', function() {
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
  // Temporizador de 20 minutos 
  document.addEventListener("DOMContentLoaded", () => {
    let duracionMinutos = 20;
    let tiempoRestante = duracionMinutos * 60; // en segundos
    let advertenciaMostrada = false;

    // Elementos del DOM 
    const tiempoSpan = document.getElementById('tiempo-restante');
    const btnSubmit = document.getElementById('btnEnviar');

    let timerInterval = null;

    function actualizarTemporizador() {
      // Render tiempo
      const minutos = Math.floor(tiempoRestante / 60);
      const segundos = tiempoRestante % 60;

      // Actualizar el texto del temporizador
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

        // Deshabilitar el botón de envío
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



</html>