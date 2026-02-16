<!--
    Logica de eliminacion de usuario
    No se elimina el usuario, unicamente se desactiva su acceso
-->

<?php
session_start();
include("conexion.php");

if ($_SESSION['rol'] !== 'admin') {
    exit("Acceso denegado");
}

$id_usuario = (int)$_POST['id_usuario'];

mysqli_begin_transaction($conn);
try {
    $sql = "UPDATE usuarios SET activo = 0 WHERE id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "i", $id_usuario);
    mysqli_stmt_execute($stmt);

    mysqli_commit($conn);

    $_SESSION['icono'] = "success";
    $_SESSION['titulo'] = "Correcto";
    $_SESSION['mensaje'] = "Usuario eliminado correctamente";
} catch (Exception $e) {
    mysqli_rollback($conn);

    $_SESSION['icono'] = "error";
    $_SESSION['titulo'] = "Error";
    $_SESSION['mensaje'] = "Error al eliminar usuario";
}

header("Location: usuarios.php");
exit;
