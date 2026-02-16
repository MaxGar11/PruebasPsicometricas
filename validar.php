<!--
    Lógica de validación de inicio de sesión de cada usuario que quiera acceder, ya sea
    administrador o un aspirante
    Se redireccionará a su panel según sea el caso
-->

<?php
session_start();
require_once "conexion.php";

if (isset($_POST['iniciar'])) { //Escucha el boton iniciar del incio de sesión

    $user = $_POST['user'];
    $password = $_POST['password']; //variables que reciben los datos del formulario

    $sql = "SELECT * FROM usuarios WHERE user = ? AND activo = 1";
    $stmt = $conn->prepare($sql); //Preparar consulta para evitar inyecciones SQL

    if (!$stmt) {
        die("Error en prepare: " . $conn->error); // Manejo de error si la preparación falla
    }

    $stmt->bind_param("s", $user);
    $stmt->execute(); // Ejecutar la consulta
    $resultado = $stmt->get_result();

    if ($resultado->num_rows === 1) {

        $usuario = $resultado->fetch_assoc(); // Obtener los datos del usuario

        if ($password === $usuario['password']) { // Verificar la contraseña si coincide

            $_SESSION['id_usuario'] = $usuario['id'];
            $_SESSION['nombre'] = $usuario['nombre'];
            $_SESSION['apellidos'] = $usuario['apellidos'];
            $_SESSION['rol'] = $usuario['rol']; // Guardar el rol del usuario en la sesión
            $_SESSION['login'] = true;
            $_SESSION['cleaver_realizado'] = $usuario['cleaver_realizado'];
            $_SESSION['16pf_realizado'] = $usuario['16pf_realizado'];

            if ($usuario['rol'] === 'admin') {
                header("Location: panel_admin.php"); // Redirigir a panel de administrador
            } else {
                header("Location: panel_aspirante.php"); // Redirigir a panel de aspirante
            }
            exit;

        } else {
            $_SESSION['icono'] = "error";
            $_SESSION['info'] = "Error";
            $_SESSION['mensaje'] = "Contraseña incorrecta";
            header("Location: index.php");
            exit;
        }
    } else {
        $_SESSION['icono'] = "error";
        $_SESSION['info'] = "Error";
        $_SESSION['mensaje'] = "Usuario no encontrado";
        header("Location: index.php");
        exit;
    }
}
