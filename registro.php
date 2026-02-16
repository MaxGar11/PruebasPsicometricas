<!--
    En este archivo se encuentra el formulario para poder crear un nuevo usuario
    Los campos que deberá llenar el administrador para agregar uno serán:
        1. Nombre
        2. Apellidos
        3. Sexo
        4. Rol deseado
        5. User
        6. Contraseña
    El archivo que hará el guardado del usuario será registrar_usuario.php
-->
<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit;
}
?>
<?php if (isset($_SESSION['mensaje'], $_SESSION['info'], $_SESSION['icono'])): ?>
    <script>
        window.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                icon: <?= json_encode($_SESSION['icono']) ?>,
                title: <?= json_encode($_SESSION['info']) ?>,
                text: <?= json_encode($_SESSION['mensaje']) ?>
            });
        });
    </script>
<?php
    unset($_SESSION['mensaje'], $_SESSION['info'], $_SESSION['icono']);
endif;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <link rel="icon" href="img/icoc.png" type="image/x-icon">
    <link rel="stylesheet" href="css/registro.css">
    <link rel="stylesheet" href="css/botones.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

    <div class="container-fluid hero">
        <div class="registro-wrapper">
            <a class="Btnatras accion btn-volver" onclick="window.location.href = 'panel_admin.php';" style="text-decoration: none; color: white;">
                    <div class="sign">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                            viewBox="0 0 16 16">
                            <path fill-rule="evenodd"
                                d="M15 8a.5.5 0 0 1-.5.5H3.707l3.147 3.146a.5.5 0 0 1-.708.708l-4-4a.5.5 0 0 1 0-.708l4-4a.5.5 0 1 1 .708.708L3.707 7.5H14.5A.5.5 0 0 1 15 8z" />
                        </svg>
                    </div>
                </a>
            <div class="row justify-content-center align-items-center min-vh-100">
                <div class="col-11 col-sm-10 col-md-8 col-lg-6 col-xl-5">

                    <div class="form-box">

                        <div class="logo text-center mb-3">
                            <img src="img/logo.png" class="img-fluid" alt="logo">
                        </div>

                        <form action="registrar_usuario.php" method="post">

                            <input type="text" class="input-field" placeholder="Nombre" name="nombre" required>
                            <input type="text" class="input-field" placeholder="Apellidos" name="apellidos" required>

                            <div class="radio-sexo input-field">
                                <p>Sexo</p>

                                <div class="radio-options">
                                    <label class="radio-item">
                                        <input type="radio" name="sexo" value="M" required>
                                        <span>Masculino</span>
                                    </label>

                                    <label class="radio-item">
                                        <input type="radio" name="sexo" value="F" required>
                                        <span>Femenino</span>
                                    </label>
                                </div>
                            </div>

                            <select name="rol" class="input-field select-field" required>
                                <option value="" disabled selected hidden class="noselected">
                                    Selecciona un rol
                                </option>
                                <option value="aspirante">Aspirante</option>
                                <option value="admin">Administrador</option>
                            </select>

                            <input type="text" class="input-field" placeholder="Usuario" name="user" required>
                            <input type="password" class="input-field" placeholder="Contraseña" name="clave" required>

                            <button type="submit" class="submit-btn button">
                                Registrar Usuario
                            </button>

                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>