<!--
    Lógica de actualización de información de un usuario existente
    Recibe los campos del formulario contenido en el modal para posteriormente hacer validaciones
-->

<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_usuario = (int)$_POST['id_usuario'];
    $nombre = trim($_POST['nombre']);
    $apellidos = trim($_POST['apellidos']);
    $usuario = trim($_POST['usuario']);
    $rol = $_POST['rol'];
    $sexo = $_POST['sexo'];
    $password = trim($_POST['password']); // Nueva contraseña (opcional)
    
    // Validación mínima
    if (empty($nombre) || empty($apellidos) || empty($usuario) || empty($rol) || empty($sexo)) {
        $_SESSION['icono'] = "error";   
        $_SESSION['titulo'] = "Error";
        $_SESSION['mensaje'] = "Todos los campos excepto la contraseña son obligatorios";
        header("Location: usuarios.php");
        exit;
    }

    error_log("ID USUARIO RECIBIDO: " . $id_usuario);
    mysqli_begin_transaction($conn);
    try {
        if (!empty($password)) {
            // Actualizar con nueva contraseña
            $sql_update = "UPDATE usuarios 
                           SET nombre = ?, apellidos = ?, user = ?, rol = ?, sexo = ?, password = ?
                           WHERE id = ?";
            $stmt = mysqli_prepare($conn, $sql_update);
            mysqli_stmt_bind_param($stmt, "ssssssi", $nombre, $apellidos, $usuario, $rol, $sexo, $password, $id_usuario);
        } else {
            // Actualizar sin cambiar la contraseña
            $sql_update = "UPDATE usuarios 
                           SET nombre = ?, apellidos = ?, user = ?, rol = ?, sexo = ?, cleaver_realizado = ?, 16pf_realizado = ?
                           WHERE id = ?";
            $stmt = mysqli_prepare($conn, $sql_update);
            mysqli_stmt_bind_param($stmt, "sssssi", $nombre, $apellidos, $usuario, $rol, $sexo, $id_usuario);
        }


        if (mysqli_stmt_execute($stmt)) {
            mysqli_commit($conn);
            $_SESSION['icono'] = "success";
            $_SESSION['titulo'] = "Éxito";
            $_SESSION['mensaje'] = "Usuario actualizado correctamente";
        } else {
            throw new Exception("Error al ejecutar la consulta de actualización");
        }
    } catch (Exception $e) {
        mysqli_rollback($conn);
        $_SESSION['mensaje'] = "Error al actualizar el usuario";
        $_SESSION['icono'] = "error";
        $_SESSION['titulo'] = "Error";
    } finally {
        mysqli_close($conn);
    }
}
// Redirigir de vuelta al CRUD de usuarios
header("Location: usuarios.php");
exit;
