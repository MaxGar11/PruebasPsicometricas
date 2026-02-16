<!--
    Panel de administrador
    En este panel, este rol tendrá acceso a:
        1. Poder añadir más usuarios con uno de los dos diferentes roles
        2. Visualizar, editar, borrar y añadir preguntas de alguna de las dos pruebas existentes 
                                    Archivo: crud_preguntas2.php
        3. Consultar los resultados de los usuarios que han respondido alguna de las pruebas
        4. Editar la información de los usuarios existentes y sus accesos a cada prueba
-->

<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Administrador</title>
    <link rel="icon" href="img/icoc.png" type="image/x-icon">
    <link rel="stylesheet" href="css/panel_admin.css">
    <link rel="stylesheet" href="css/botones.css">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>

<body>
    <?php
    session_start();

    if (!isset($_SESSION['login']) || $_SESSION['rol'] !== 'admin') {
        header("Location: index.php");
        exit;
    }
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


        <!-- Opciones de acceso -->
        <div class="row p-2 justify-content-center text-center pt-2">
            <div class="col-lg-4 col-md-6 col-sm-12">
                <!-- Card para ir al registro de usuarios -->
                <div class="card shadow-lg p-3 mb-5 bg-body-tertiary rounded border border-light border-3 rounded-3">
                    <div class="card-body">
                        <h3 class="card-title">Registro de usuarios</h3>
                        <img src="img/register.png" class="card-img-top" alt="usuario" style="width: 140px; height: 140px;"><br><br>
                        <a href="registro.php" class="btn-shadow10">Ir al Registro</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <!-- card para ir al login -->
                <div class="card shadow-lg p-3 mb-5 bg-body-tertiary rounded border border-light border-3 rounded-3">
                    <div class="card-body">
                        <h3 class="card-title">Modificar preguntas</h3>
                        <img src="img/question.png" class="card-img-top" alt="login" style="width: 150px; height: 140px;"><br><br>
                        <a href="crud_preguntas2.php" class="btn-shadow10">Ir a Preguntas</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <!-- card para ir al login -->
                <div class="card shadow-lg p-3 mb-5 bg-body-tertiary rounded border border-light border-3 rounded-3">
                    <div class="card-body">
                        <h3 class="card-title">Resultados</h3>
                        <img src="img/resultados.gif" class="card-img-top" alt="login" style="width: 150px; height: 140px;"><br><br>
                        <a href="lista_aspirantes.php" class="btn-shadow10">Ir a Resultados</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-12">
                <!-- card para ir al login -->
                <div class="card shadow-lg p-3 mb-5 bg-body-tertiary rounded border border-light border-3 rounded-3">
                    <div class="card-body">
                        <h3 class="card-title">Edición de Usuarios</h3>
                        <img src="img/grupo-usuarios-sombra.png" class="card-img-top" alt="login" style="width: 150px; height: 140px;"><br><br>
                        <a href="usuarios.php" class="btn-shadow10">Ir a Usuarios</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>