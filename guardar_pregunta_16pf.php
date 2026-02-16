<!--
    Lógica de guardado de pregunta 16PF
    Donde recibimos los campos del modal "modalpregunta16pf.php"
    Las preguntas se añaden consecutivamente
    A diferencia de la prueba Cleaver, estas preguntas hacen uso de una tabla extra (evaluacion_16pf),
    donde se almacenará el puntaje de cada opcion para procesarlo posteriormente en la graficación
-->

<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Pregunta 16PF
    $pregunta = trim($_POST['pregunta']);
    $factor   = trim($_POST['factor']);

    // Opciones y sus puntos
    $op1  = trim($_POST['opcion1']);
    $val1 = (int)$_POST['valor1'];

    $op2  = trim($_POST['opcion2']);
    $val2 = (int)$_POST['valor2'];

    $op3  = trim($_POST['opcion3']);
    $val3 = (int)$_POST['valor3'];

    // Validación
    if ($pregunta === '' || $factor === '') {
        $_SESSION['icono']   = "error";
        $_SESSION['titulo']  = "Error";
        $_SESSION['mensaje'] = "La pregunta y el factor son obligatorios";
        header("Location: crud_preguntas2.php");
        exit;
    }

    if ($op1 === '' || $op2 === '' || $op3 === '') {
        $_SESSION['icono']   = "error";
        $_SESSION['titulo']  = "Error";
        $_SESSION['mensaje'] = "Todas las opciones deben tener texto";
        header("Location: crud_preguntas2.php");
        exit;
    }

    if (!in_array($val1, [0, 1, 2], true) || !in_array($val2, [0, 1, 2], true) || !in_array($val3, [0, 1, 2], true)) {
        $_SESSION['icono']   = "error";
        $_SESSION['titulo']  = "Error";
        $_SESSION['mensaje'] = "Los valores deben ser 0, 1 o 2";
        header("Location: crud_preguntas2.php");
        exit;
    }

    // Iniciar transacción
    mysqli_begin_transaction($conn);

    try {

        /* Obtener siguiente orden de pregunta */
        $sqlOrden = "SELECT IFNULL(MAX(orden), 0) + 1 AS siguiente
                     FROM preguntas_16pf";

        $resOrden = mysqli_query($conn, $sqlOrden);
        $fila     = mysqli_fetch_assoc($resOrden);
        $orden    = $fila['siguiente'];

        /* Insertar pregunta */
        $sqlPregunta = "INSERT INTO preguntas_16pf (pregunta, factor, orden, activo)
                        VALUES (?, ?, ?, 1)";

        $stmtPregunta = mysqli_prepare($conn, $sqlPregunta);
        mysqli_stmt_bind_param($stmtPregunta, "ssi", $pregunta, $factor, $orden);
        mysqli_stmt_execute($stmtPregunta);

        $id_pregunta = mysqli_insert_id($conn);
        mysqli_stmt_close($stmtPregunta);

        /* Insertar opciones (solo texto) */
        $sqlOpciones = "INSERT INTO opciones_16pf (id_pregunta, texto_opcion)
                        VALUES (?, ?)";

        $stmtOpciones = mysqli_prepare($conn, $sqlOpciones);

        // Opción 1
        mysqli_stmt_bind_param($stmtOpciones, "is", $id_pregunta, $op1);
        mysqli_stmt_execute($stmtOpciones);
        $id_opcion1 = mysqli_insert_id($conn);

        // Opción 2
        mysqli_stmt_bind_param($stmtOpciones, "is", $id_pregunta, $op2);
        mysqli_stmt_execute($stmtOpciones);
        $id_opcion2 = mysqli_insert_id($conn);

        // Opción 3
        mysqli_stmt_bind_param($stmtOpciones, "is", $id_pregunta, $op3);
        mysqli_stmt_execute($stmtOpciones);
        $id_opcion3 = mysqli_insert_id($conn);

        mysqli_stmt_close($stmtOpciones);

        /* Insertar evaluación (puntos de cada opción) */
        $sqlEvaluacion = "INSERT INTO evaluacion_16pf (id_pregunta, id_opcion, puntos)
                          VALUES (?, ?, ?)";

        $stmtEvaluacion = mysqli_prepare($conn, $sqlEvaluacion);

        // Evaluación opción 1
        mysqli_stmt_bind_param($stmtEvaluacion, "iii", $id_pregunta, $id_opcion1, $val1);
        mysqli_stmt_execute($stmtEvaluacion);

        // Evaluación opción 2
        mysqli_stmt_bind_param($stmtEvaluacion, "iii", $id_pregunta, $id_opcion2, $val2);
        mysqli_stmt_execute($stmtEvaluacion);

        // Evaluación opción 3
        mysqli_stmt_bind_param($stmtEvaluacion, "iii", $id_pregunta, $id_opcion3, $val3);
        mysqli_stmt_execute($stmtEvaluacion);

        mysqli_stmt_close($stmtEvaluacion);

        // Confirmar transacción
        mysqli_commit($conn);

        $_SESSION['icono']   = "success";
        $_SESSION['titulo']  = "Correcto";
        $_SESSION['mensaje'] = "La pregunta se guardó correctamente";
    } catch (Exception $e) {

        mysqli_rollback($conn);

        $_SESSION['icono']   = "error";
        $_SESSION['titulo']  = "Error";
        $_SESSION['mensaje'] = "Ocurrió un error al guardar la pregunta: " . $e->getMessage();

        error_log("Error al agregar pregunta 16PF: " . $e->getMessage());
    }

    mysqli_close($conn);
    header("Location: crud_preguntas2.php");
    exit;
}
