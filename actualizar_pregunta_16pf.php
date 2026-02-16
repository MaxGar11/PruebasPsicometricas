<!--
    Archivo que contiene la logica de actualización de cada pregunta
-->

<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id_pregunta = (int)$_POST['id_pregunta'];
    $pregunta    = trim($_POST['pregunta']);
    $factor      = $_POST['factor'];

    // Recibir IDs de opciones desde el formulario
    $id_opcion1 = (int)$_POST['id_opcion1'];
    $id_opcion2 = (int)$_POST['id_opcion2'];
    $id_opcion3 = (int)$_POST['id_opcion3'];

    $opciones = [
        ['id' => $id_opcion1, 'texto' => trim($_POST['opcion1']), 'puntos' => (int)$_POST['valor1']],
        ['id' => $id_opcion2, 'texto' => trim($_POST['opcion2']), 'puntos' => (int)$_POST['valor2']],
        ['id' => $id_opcion3, 'texto' => trim($_POST['opcion3']), 'puntos' => (int)$_POST['valor3']],
    ];

    // Validaciones
    if ($pregunta === '' || $factor === '') {
        $_SESSION['icono'] = "error";
        $_SESSION['titulo'] = "Error";
        $_SESSION['mensaje'] = "La pregunta y el factor son obligatorios";
        header("Location: crud_preguntas2.php");
        exit;
    }

    foreach ($opciones as $op) {
        if ($op['texto'] === '' || !in_array($op['puntos'], [0, 1, 2], true)) {
            $_SESSION['icono'] = "error";
            $_SESSION['titulo'] = "Error";
            $_SESSION['mensaje'] = "Todas las opciones deben tener texto y valor válido (0, 1 o 2)";
            header("Location: crud_preguntas2.php");
            exit;
        }
    }

    mysqli_begin_transaction($conn);

    try {

        /* Actualizar pregunta */
        $sql_preg = "UPDATE preguntas_16pf 
                     SET pregunta = ?, factor = ?
                     WHERE id = ?";

        $stmt_preg = mysqli_prepare($conn, $sql_preg);
        mysqli_stmt_bind_param($stmt_preg, "ssi", $pregunta, $factor, $id_pregunta);
        mysqli_stmt_execute($stmt_preg);
        mysqli_stmt_close($stmt_preg);

        /* Actualizar cada opción */
        $sql_op = "UPDATE opciones_16pf 
                   SET texto_opcion = ?
                   WHERE id = ?";

        $stmt_op = mysqli_prepare($conn, $sql_op);

        foreach ($opciones as $op) {
            mysqli_stmt_bind_param($stmt_op, "si", $op['texto'], $op['id']);
            mysqli_stmt_execute($stmt_op);
        }
        mysqli_stmt_close($stmt_op);

        /* Actualizar o insertar en evaluacion_16pf */
        foreach ($opciones as $op) {
            // Verificar si ya existe un registro
            $sql_check = "SELECT id FROM evaluacion_16pf 
                         WHERE id_pregunta = ? AND id_opcion = ?";

            $stmt_check = mysqli_prepare($conn, $sql_check);
            mysqli_stmt_bind_param($stmt_check, "ii", $id_pregunta, $op['id']);
            mysqli_stmt_execute($stmt_check);
            $result_check = mysqli_stmt_get_result($stmt_check);

            if (mysqli_num_rows($result_check) > 0) {
                // Ya existe, actualizar
                $sql_eval = "UPDATE evaluacion_16pf 
                            SET puntos = ?
                            WHERE id_pregunta = ? AND id_opcion = ?";

                $stmt_eval = mysqli_prepare($conn, $sql_eval);
                mysqli_stmt_bind_param($stmt_eval, "iii", $op['puntos'], $id_pregunta, $op['id']);
                mysqli_stmt_execute($stmt_eval);
                mysqli_stmt_close($stmt_eval);
            } else {
                // No existe, insertar
                $sql_eval = "INSERT INTO evaluacion_16pf (id_pregunta, id_opcion, puntos) 
                            VALUES (?, ?, ?)";

                $stmt_eval = mysqli_prepare($conn, $sql_eval);
                mysqli_stmt_bind_param($stmt_eval, "iii", $id_pregunta, $op['id'], $op['puntos']);
                mysqli_stmt_execute($stmt_eval);
                mysqli_stmt_close($stmt_eval);
            }

            mysqli_stmt_close($stmt_check);
        }

        mysqli_commit($conn);

        $_SESSION['icono'] = "success";
        $_SESSION['titulo'] = "Correcto";
        $_SESSION['mensaje'] = "Pregunta 16PF actualizada correctamente";
    } catch (Exception $e) {

        mysqli_rollback($conn);

        $_SESSION['icono'] = "error";
        $_SESSION['titulo'] = "Error";
        $_SESSION['mensaje'] = "Ocurrió un error al actualizar la pregunta: " . $e->getMessage();

        error_log("Error 16PF: " . $e->getMessage());
    }

    mysqli_close($conn);
    header("Location: crud_preguntas2.php");
    exit;
}
