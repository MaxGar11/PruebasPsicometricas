<!--
    Index del proyecto
    Vista donde se inicia sesión para ambos roles de usuarios: "administrador" y "aspirante"
    Para validar el acceso de cada usuario se hace el proceso en el archivo validar.php
-->

<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <link rel="icon" href="img/icoc.png" type="image/x-icon">
    <!-- Agregamos css -->
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="css/botones.css">
    <!-- Boostrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <!-- Sweetalert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>

    <?php
    // inciamos secion para el sweetalert
    session_start();
    // condicion para ver si recibimos el mensaje
    if (isset($_SESSION['mensaje'])) {
        $respuesta =  $_SESSION['mensaje'];
        $info = $_SESSION['info'];
        $icono = $_SESSION['icono']; ?>
        <script>
            Swal.fire({
                icon: "<?php echo $icono; ?>",
                title: "<?php echo $info; ?>",
                text: "<?php echo $respuesta; ?>",

            });
        </script>
    <?php
    }
    // cerramos la sesion
    session_destroy();
    ?>

    <!-- seccion para el fondo de la pagina -->
    <section class="vh-100 gradient-custom h-100 d-inline-block" style="width: 100%; height: 100%;">
        <!-- contenedor del formulario -->
        <div class="container py-2 h-100 ">
            <!-- posicion de formulario -->
            <div class="row d-flex justify-content-center align-items-center h-100 ">
                <!-- posiciones responsivas del formulario -->
                <div class="col-12 col-md-8 col-lg-6 col-xl-5 ">
                    <!-- card del formulario -->
                    <div class="card rounded-4 ">
                        <div class="card-body p-5 text-center form-box rounded-4 ">

                            <div>
                                <!-- Formulario de registro -->
                                <form action="validar.php" class="mx-auto needs-validation" method="post">

                                    <img src="img/logo.png" class="rounded mx-auto" alt="logo">
                                    <h3 class="titulo">Login</h3><br>

                                    <div class="form-floating mb-3">
                                        <input type="text"
                                            class="form-control border-info"
                                            name="user"
                                            required
                                            placeholder="Usuario">
                                        <label>Usuario</label>
                                    </div><br>

                                    <div class="form-floating mb-3">
                                        <input type="password"
                                            class="form-control border-info"
                                            name="password"
                                            required
                                            placeholder="Contraseña">
                                        <label>Contraseña</label>
                                    </div><br>

                                    <div class="d-grid gap-2 col-6 mx-auto">
                                        <button type="submit" name="iniciar" class="btnregistrar">
                                            Iniciar sesión
                                        </button>
                                    </div>

                                </form>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>