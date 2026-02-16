<!--
    Lógica de guardado de pregunta Cleaver
    Donde recibimos los campos del modal "modalpreguntaCleaver.php"
    Las preguntas se añaden consecutivamente
-->

<?php
session_start();
include("conexion.php");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $opciones = [];

    for ($i = 1; $i <= 4; $i++) {
        $texto = trim($_POST["opcion$i"]);
        $fm = trim($_POST["factor_m$i"]);
        $fl = trim($_POST["factor_l$i"]);

        if ($texto === "") {
            $_SESSION['icono'] = "error";
            $_SESSION['titulo'] = "Error";
            $_SESSION['mensaje'] = "Todas las opciones deben tener texto";
            header("Location: crud_preguntas2.php");
            exit;
        }

        // Validación Cleaver correcta
        if ($fm === "" && $fl === "") {
            $_SESSION['icono'] = "error";
            $_SESSION['titulo'] = "Error";
            $_SESSION['mensaje'] = "Cada opción debe tener al menos un factor (MÁS o MENOS)";
            header("Location: crud_preguntas2.php");
            exit;
        }

        $opciones[] = [
            'texto' => $texto,
            'fm' => $fm ?: null,
            'fl' => $fl ?: null
        ];
    }

    mysqli_begin_transaction($conn);

    try {

        // Obtener orden
        $sqlOrden = "SELECT IFNULL(MAX(orden),0)+1 AS siguiente FROM preguntas_cleaver";
        $resOrden = mysqli_query($conn, $sqlOrden);
        $orden = mysqli_fetch_assoc($resOrden)['siguiente'];

        // Insertar bloque
        $sqlBloque = "INSERT INTO preguntas_cleaver (orden) VALUES (?)";
        $stmtBloque = mysqli_prepare($conn, $sqlBloque);
        mysqli_stmt_bind_param($stmtBloque, "i", $orden);
        mysqli_stmt_execute($stmtBloque);

        $id_pregunta = mysqli_insert_id($conn);
        mysqli_stmt_close($stmtBloque);

        // Insertar opciones
        $sqlOpc = "INSERT INTO opciones_cleaver 
                   (id_pregunta, texto_opcion, factor_m, factor_l)
                   VALUES (?, ?, ?, ?)";

        $stmtOpc = mysqli_prepare($conn, $sqlOpc);

        foreach ($opciones as $op) {
            mysqli_stmt_bind_param(
                $stmtOpc,
                "isss",
                $id_pregunta,
                $op['texto'],
                $op['fm'],
                $op['fl']
            );
            mysqli_stmt_execute($stmtOpc);
        }

        mysqli_stmt_close($stmtOpc);
        mysqli_commit($conn);

        $_SESSION['icono'] = "success";
        $_SESSION['titulo'] = "Correcto";
        $_SESSION['mensaje'] = "Bloque Cleaver guardado correctamente";

    } catch (Exception $e) {

        mysqli_rollback($conn);
        $_SESSION['icono'] = "error";
        $_SESSION['titulo'] = "Error";
        $_SESSION['mensaje'] = "Error al guardar el bloque";
    }

    mysqli_close($conn);
    header("Location: crud_preguntas2.php");
    exit;
}
