<!-- 
    En este archivo se almacena la logica de registro de un nuevo usuario
    Donde se verificará que el contenido de cada campo no esté vacío y que no exista un usuario
    con un mismo nombre, apellido y usario registrado en la tabla usuarios
-->

<?php
session_start();
require_once "conexion.php";
if (!isset($_SESSION['login']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nombre     = trim($_POST['nombre']);
    $apellidos  = trim($_POST['apellidos']);
    $rol        = trim($_POST['rol']);          // Obtener campos del formulario
    $user       = trim($_POST['user']);
    $password   = trim($_POST['clave']);
    $sexo      = trim($_POST['sexo']);

    if (
        empty($nombre) ||
        empty($apellidos) ||
        empty($rol) ||
        empty($user) ||
        empty($password) || empty($sexo)            //Validaciones simples
    ) {
        $_SESSION['icono']  = "error";
        $_SESSION['info']   = "Error";
        $_SESSION['mensaje'] = "Todos los campos son obligatorios";
        header("Location: registro.php");
        exit;
    }

    if (!in_array($rol, ['admin', 'aspirante'])) {
        $_SESSION['icono']  = "error";
        $_SESSION['info']   = "Error";
        $_SESSION['mensaje'] = "Rol no válido";
        header("Location: registro.php");
        exit;
    }

    $sqlCheck = "SELECT id FROM usuarios WHERE user = ? OR nombre = ? OR apellidos = ?";
    $stmtCheck = mysqli_prepare($conn, $sqlCheck);
    mysqli_stmt_bind_param($stmtCheck, "sss", $user, $nombre, $apellidos);
    mysqli_stmt_execute($stmtCheck);
    mysqli_stmt_store_result($stmtCheck);

    if (mysqli_stmt_num_rows($stmtCheck) > 0) {
        $_SESSION['icono']  = "error";
        $_SESSION['info']   = "Error";
        $_SESSION['mensaje'] = "El usuario ya existe";
        header("Location: registro.php");
        exit;
    }
    mysqli_stmt_close($stmtCheck);

    $sqlInsert = "INSERT INTO usuarios (nombre, apellidos, sexo, rol, user, password)
                  VALUES (?, ?, ?, ?, ?, ?)";

    $stmtInsert = mysqli_prepare($conn, $sqlInsert);
    mysqli_stmt_bind_param(
        $stmtInsert,
        "ssssss",
        $nombre,
        $apellidos,
        $sexo,
        $rol,
        $user,
        $password
    );

    if (mysqli_stmt_execute($stmtInsert)) {

        $_SESSION['icono']   = 'success';
        $_SESSION['info']    = 'Usuario creado';
        $_SESSION['mensaje'] = 'El usuario se registró correctamente.';
        header("Location: registro.php");
        exit;
    } else {

        $_SESSION['icono']   = 'error';
        $_SESSION['info']    = 'Error al registrar';
        $_SESSION['mensaje'] = 'El correo ya está registrado.';
        header("Location: registro.php");
        exit;
    }

    mysqli_stmt_close($stmtInsert);
    mysqli_close($conn);
}
