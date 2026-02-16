<!-- 
    ****panel_aspirante.php***
    Panel de control para aspirantes, muestra las pruebas disponibles y el estado de cada una.
    Solo accesible para usuarios con rol 'aspirante'.
-->

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pruebas de Reclutamiento</title>
    <link rel="icon" href="img/icoc.png" type="image/x-icon">
    <link rel="stylesheet" href="css/panel_admin.css">
    <link rel="stylesheet" href="css/botones.css">
    <!-- Sweetalert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
    <?php
    session_start();

    if (
        !isset($_SESSION['login']) ||
        $_SESSION['login'] !== true ||
        !isset($_SESSION['id_usuario']) ||
        $_SESSION['rol'] !== 'aspirante' // Verificar que el rol es 'aspirante', solo el aspirante puede acceder
    ) {
        header("Location: index.php");
        exit;
    }

    $id_usuario = (int)$_SESSION['id_usuario'];

    include("conexion.php");

    $sql = "SELECT cleaver_realizado, 16pf_realizado 
        FROM usuarios 
        WHERE id = ?";

    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_usuario);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    $estado = mysqli_fetch_assoc($result);

    if (!$estado) {
        die("Error: usuario no encontrado");
    }

    $cleaver_realizado = (int)$estado['cleaver_realizado'];
    $pf16_realizado    = (int)$estado['16pf_realizado'];


    ?>
    <?php
    // ALERTA DE FALLO (envío de prueba)
    if (isset($_SESSION['alerta_error'])): ?>
        <script>
            Swal.fire({
                icon: "<?= $_SESSION['alerta_error']['icono'] ?>",
                title: "<?= $_SESSION['alerta_error']['titulo'] ?>",
                text: "<?= $_SESSION['alerta_error']['mensaje'] ?>",
                confirmButtonColor: "#198754"
            });
        </script>
    <?php
        unset($_SESSION['alerta_exito']);
    endif;
    ?>
    <?php
    // ALERTA DE ÉXITO (envío de prueba)
    if (isset($_SESSION['alerta_exito'])): ?>
        <script>
            Swal.fire({
                icon: "<?= $_SESSION['alerta_exito']['icono'] ?>",
                title: "<?= $_SESSION['alerta_exito']['titulo'] ?>",
                text: "<?= $_SESSION['alerta_exito']['mensaje'] ?>",
                confirmButtonColor: "#198754"
            });
        </script>
    <?php
        unset($_SESSION['alerta_exito']);
    endif;
    ?>

    <?php
    // ALERTA DE BLOQUEO (intento de repetir prueba)
    if (isset($_SESSION['alerta_bloqueo'])): ?>
        <script>
            Swal.fire({
                icon: "<?= $_SESSION['alerta_bloqueo']['icono'] ?>",
                title: "<?= $_SESSION['alerta_bloqueo']['titulo'] ?>",
                text: "<?= $_SESSION['alerta_bloqueo']['mensaje'] ?>",
                confirmButtonColor: "#dc3545"
            });
        </script>
    <?php
        unset($_SESSION['alerta_bloqueo']);
    endif;
    ?>



    <div class="container-fluid min-vh-100 d-flex flex-column">

        <!-- Parte superor donde se encuentra el logo y el titulo -->
        <div class="row p-3 align-items-center mb-4">
            <div class="col-12">

                <div class="d-flex flex-column flex-md-row align-items-center justify-content-between gap-3">

                    <!-- Logo -->
                    <div class="d-flex align-items-center">
                        <img src="img/logo.png" class="img-fluid" alt="logo" style="max-width: 90px;">
                    </div>

                    <!-- Título -->
                    <div class="text-center flex-grow-1">
                        <h1 class="mb-0 fs-3 fs-md-2">Save Company</h1>
                        <h4 class="mb-0 fs-6 fs-md-5">Pruebas de Reclutamiento</h4>
                    </div>

                    <!-- Cerrar sesión -->
                    <div>
                        <form action="cerrar_sesion.php" method="POST">
                            <button type="submit" class="btn btn-outline-danger btn-sm btn-md">
                                Cerrar sesión
                            </button>
                        </form>
                    </div>

                </div>

            </div>
        </div>

        <div class="container">
            <div class="row">
                <div class="col-12 text-center mb-4">
                    <p>¡Bienvenido!, <?= htmlspecialchars($_SESSION['nombre']) ?> <?= htmlspecialchars($_SESSION['apellidos']) ?></p>
                </div>
            </div>
        </div>


        <!-- Opciones de acceso -->
        <div class="row p-2 justify-content-center text-center pt-2">
            <div class="col-lg-4 col-md-6 col-sm-12">
                <!-- Card para ir a la prueba Cleaver -->
                <div class="card shadow-lg p-3 mb-5 bg-body-tertiary rounded border border-light border-3 rounded-3">
                    <div class="card-body">
                        <h3 class="card-title">Prueba 1</h3>
                        <img src="img/pruebaCleaver.gif" class="card-img-top" alt="Prueba Cleaver" style="width: 140px; height: 140px;"><br><br>
                        <a href="pruebaCleaver.php" class="btn-shadow10">Ir al Prueba</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <!-- card para ir a la prueba 16PF -->
                <div class="card shadow-lg p-3 mb-5 bg-body-tertiary rounded border border-light border-3 rounded-3">
                    <div class="card-body">
                        <h3 class="card-title">Prueba 2</h3>
                        <img src="img/prueba16pf.gif" class="card-img-top" alt="Prueba 16PF" style="width: 150px; height: 140px;"><br><br>
                        <a href="prueba16pf.php" class="btn-shadow10">Ir a Prueba</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>