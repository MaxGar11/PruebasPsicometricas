<!--
    Archivo que lista las preguntas ingresadas al banco de preguntas de cada prueba a través de 
    la tabla_preguntas.php
    Este archivo únicamente lista las preguntas, permitiendo ordenar las preguntas y redirigir a los modales
    correspondientes de agregar pregunta o modificar la misma.

-->

<?php
session_start();

if (!isset($_SESSION['login']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Preguntas - CRUD</title>
    <link rel="icon" href="img/icoc.png" type="image/x-icon">
    <link rel="stylesheet" href="css/crud_preguntas.css">
    <link rel="stylesheet" href="css/botones.css">
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <!-- SweetAlert -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
</head>
<?php if (isset($_SESSION['mensaje'])): ?>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            Swal.fire({
                icon: <?= json_encode($_SESSION['icono']) ?>,
                title: <?= json_encode($_SESSION['titulo']) ?>,
                text: <?= json_encode($_SESSION['mensaje']) ?>,
                confirmButtonColor: "#3085d6"
            });
        });
    </script>
<?php
    unset($_SESSION['icono'], $_SESSION['titulo'], $_SESSION['mensaje']);
endif; ?>


<body>
    <div class="col-lg-1 col-md-12 col-sm-12 p-1 text-center">
        <a href="panel_admin.php" class="d-inline-block">
            <img src="img/logo.png"
                class="rounded img-fluid"
                alt="logo"
                style="cursor: pointer;">
        </a>
    </div>
    <div class="container my-4" id="PreguntasCleaver">

        <!-- Modales -->
        <?php include("modalpreguntaCleaver.php"); ?>
        <?php include("modalpregunta16pf.php"); ?>
        <?php include("modal_edicionCleaver.php"); ?>
        <?php include("modal_eliminar_bloque.php"); ?>
        <?php include("modal_edicion16pf.php"); ?>
        <?php include("modal_eliminar_16pf.php"); ?>

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold mb-0">Gestión de Preguntas</h4>
            <div class="d-flex gap-2">
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalpreguntaCleaver">
                    Añadir pregunta Cleaver
                </button>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalpregunta16pf">
                    Añadir pregunta 16pf
                </button>
            </div>
        </div>
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
            <div>
                <select id="filtro_prueba" class="form-select">
                    <option value="all">Pruebas: Todas</option>
                    <option value="cleaver">Cleaver</option>
                    <option value="16pf">16pf</option>
                </select>
            </div>

            <div class="input-group" style="max-width:420px;">
                <input id="search" class="form-control" placeholder="Buscar pregunta u opción...">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
            </div>

        </div>
        <div id="tabla" class="table-responsive shadow-sm rounded"></div>
    </div>
</body>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    let dtCleaver = null;
    let dt16pf = null;

    //Funcion que carga el contenido de la tabla desde el archivo de tabla_preguntas.php
    function loadTabla() {
        const prueba = document.getElementById("filtro_prueba").value;
        const url = `tabla_preguntas.php?prueba=${encodeURIComponent(prueba)}&r=${Date.now()}`;

        $.ajax({
            type: 'GET',
            url,
            success: function(html) {


                if (dtCleaver) {
                    dtCleaver.destroy();
                    dtCleaver = null;
                }
                if (dt16pf) {
                    dt16pf.destroy();
                    dt16pf = null;
                }

                $('#tabla').html(html);


                if ($("#tabla-cleaver").length) {
                    dtCleaver = $("#tabla-cleaver").DataTable({
                        responsive: true,
                        pageLength: 25,
                        searching: true,
                        dom: 'rtip',
                        language: {
                            info: "Mostrando _START_ a _END_ de _TOTAL_ preguntas",
                            infoEmpty: "No hay preguntas para mostrar",
                            infoFiltered: "(filtrado de _MAX_ preguntas)"
                        }
                    });
                }


                if ($("#tabla-16pf").length) {
                    dt16pf = $("#tabla-16pf").DataTable({
                        responsive: {
                            details: {
                                type: 'inline'
                            }
                        },
                        pageLength: 25,
                        searching: true,
                        dom: 'rtip',
                        autoWidth: false,
                        language: {
                            info: "Mostrando _START_ a _END_ de _TOTAL_ preguntas",
                            infoEmpty: "No hay preguntas para mostrar",
                            infoFiltered: "(filtrado de _MAX_ preguntas)"
                        }
                    });

                    const isXXS = window.innerWidth <= 360;
                    dt16pf.column(5).visible(!isXXS, false);
                    dt16pf.columns.adjust().responsive.recalc();
                }


                const txt = localStorage.getItem("searchtxt") || "";
                $("#search").val(txt);

                if (dtCleaver) dtCleaver.search(txt).draw();
                if (dt16pf) dt16pf.search(txt).draw();
            }
        });
    }

    // filtro
    $("#filtro_prueba").on("change", function() {
        loadTabla();
    });

    // búsqueda     
    $("#search").on("keyup", function() {
        localStorage.setItem("searchtxt", this.value);
        if (dtCleaver) dtCleaver.search(this.value).draw();
        if (dt16pf) dt16pf.search(this.value).draw();
    });

    // primera carga
    loadTabla();
</script>
<script>
    //Funcion para pasar id de la pregunta que se quiere ocultar de la prueba 16PF hacia el modal de eliminacion
    function eliminar16pf(id) {
        document.getElementById('delete_id_16pf').value = id;

        const modal = new bootstrap.Modal(
            document.getElementById('modalEliminar16pf')
        );
        modal.show();
    }

    //Funcion para pasar id de la pregunta que se quiere ocultar de la prueba Cleaver hacia el modal de eliminacion
    function eliminarCleaver(id) {
        document.getElementById('delete_id_bloque').value = id;

        const modal = new bootstrap.Modal(
            document.getElementById('modalEliminarBloque')
        );
        modal.show();
    }
</script>

</html>