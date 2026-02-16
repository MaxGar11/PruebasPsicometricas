<!--
    Lógica de reseteo de prueba
    Mediante el id del usuario que se quiere modificar
    
    El reseteo de alguna prueba consiste en borrar las respuestas del usuario (BORRAR) para que no haya
    incongruencias con la existencia de diversas respuestas por un mismo usuario, para posteriormente incrementar
    el numero de intentos de la prueba seleccionada y cambiar el estado de la bandera que permite al usuario poder 
    contestar de nueva la prueba
-->

<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

include("conexion.php");

if (!isset($_SESSION['login']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit;
}

$id_usuario = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$tipo       = $_GET['tipo'] ?? '';

if ($id_usuario <= 0 || !in_array($tipo, ['cleaver', '16pf'])) {
    $_SESSION['icono'] = "error";
    $_SESSION['titulo'] = "Error";
    $_SESSION['mensaje'] = "Parámetros inválidos";
    header("Location: usuarios.php");
    exit;
}

mysqli_begin_transaction($conn);

try {

    if ($tipo === 'cleaver') {

        /* Borrar respuestas Cleaver */
        $sql_delete = "DELETE FROM respuestas_cleaver WHERE id_usuario = ?";
        $stmt = mysqli_prepare($conn, $sql_delete);
        mysqli_stmt_bind_param($stmt, "i", $id_usuario);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        /* Resetear bandera e incrementar intento */
        $sql_user = "UPDATE usuarios
                     SET cleaver_realizado = 0,
                         intentos_cleaver = intentos_cleaver + 1
                     WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql_user);
        mysqli_stmt_bind_param($stmt, "i", $id_usuario);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if (isset($_SESSION['id_usuario']) && $_SESSION['id_usuario'] == $id_usuario_reseteado) {
            $_SESSION['cleaver_realizado'] = 0;
            // o $_SESSION['16pf_realizado'] = 0;
        }

        $mensaje = "La prueba Cleaver fue reseteada correctamente";
    } elseif ($tipo === '16pf') {

        /* Borrar respuestas 16PF */
        $sql_delete = "DELETE FROM respuestas_16pf WHERE id_usuario = ?";
        $stmt = mysqli_prepare($conn, $sql_delete);
        mysqli_stmt_bind_param($stmt, "i", $id_usuario);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        /* Resetear bandera e incrementar intento */
        $sql_user = "UPDATE usuarios
                     SET 16pf_realizado = 0,
                         intentos_16pf = intentos_16pf + 1
                     WHERE id = ?";
        $stmt = mysqli_prepare($conn, $sql_user);
        mysqli_stmt_bind_param($stmt, "i", $id_usuario);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        if (isset($_SESSION['id_usuario']) && $_SESSION['id_usuario'] == $id_usuario_reseteado) {
            $_SESSION['16pf_realizado'] = 0;
            // o $_SESSION['16pf_realizado'] = 0;
        }

        $mensaje = "La prueba 16PF fue reseteada correctamente";
    }

    mysqli_commit($conn);

    $_SESSION['icono'] = "success";
    $_SESSION['titulo'] = "Correcto";
    $_SESSION['mensaje'] = $mensaje;
} catch (Exception $e) {

    mysqli_rollback($conn);

    $_SESSION['icono'] = "error";
    $_SESSION['titulo'] = "Error";
    $_SESSION['mensaje'] = "Error al resetear la prueba";

    error_log("RESET PRUEBA ERROR: " . $e->getMessage());
}

mysqli_close($conn);
header("Location: usuarios.php");
exit;
