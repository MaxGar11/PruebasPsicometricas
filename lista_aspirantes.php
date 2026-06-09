<!--
    Este archivo lista los aspirantes que han respondido alguna de las dos pruebas y marca
    qué prueba, usando DataTables para mostrar la información de forma ordenada y con buscador.
    Donde se crea la tabla de los aspirantes, y se realizan las consultas para obtener cada usuario que ha presentado cada prueba,
    se llama tabla_resultados.php
    Cada aspirante dentro de este listado tiene un boton que permite observar las graficas del usuario
    seleccionado, para ello se manda a la página de graficas_resultados.php el id del aspirante seleccionado
-->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Aspirantes</title>
    <link rel="icon" href="img/icoc.png" type="image/x-icon">
    <link rel="stylesheet" href="css/lista_aspirantes.css">
    <link rel="stylesheet" href="css/botones.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
</head>

<body>
    <?php
    session_start();

    if (!isset($_SESSION['login']) || $_SESSION['rol'] !== 'admin') {
        header("Location: index.php");
        exit;
    }
    ?>
    <?php if (isset($_SESSION['mensaje'])) { ?>
        <script>
            Swal.fire({
                icon: "<?php echo $_SESSION['icono']; ?>",
                title: "<?php echo $_SESSION['titulo']; ?>",
                text: "<?php echo $_SESSION['mensaje']; ?>",
                confirmButtonColor: "#3085d6"
            });
        </script>
    <?php
        unset($_SESSION['icono'], $_SESSION['titulo'], $_SESSION['mensaje']);
    } ?>

    <div class="row align-items-center p-2">

        <div class="col-lg-1 col-md-2 col-sm-12 text-start">
            <button
                class="btn btn-outline-secondary d-flex align-items-center gap-1"
                onclick="history.back()">
                <i class="bi bi-arrow-left"></i>
                <span class="d-none d-md-inline">Regresar</span>
            </button>
        </div>

        <div class="col-lg-10 col-md-8 col-sm-12 text-center">
            <h3 class="m-0">Lista de resultados</h3>
        </div>

        <div class="col-lg-1 col-md-2 col-sm-12 text-end">
            <a href="panel_admin.php" class="d-inline-block">
                <img src="img/logo.png"
                    class="rounded img-fluid"
                    alt="logo"
                    style="cursor: pointer; max-height: 55px;">
            </a>
        </div>

    </div>


    <div class="container my-4" id="Listado_respuestas">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold text-center">Resultados de aspirantes</h4>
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
                <input id="search" class="form-control" placeholder="Buscar por nombre o usuario...">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
            </div>

        </div>
        <div id="tabla" class="table-responsive shadow-sm rounded">
            <table id="tabla-aspirantes"></table>
        </div>
    </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>


    <script>
        let dt = null;

        function loadTabla() {
            const prueba = document.getElementById("filtro_prueba").value;

            $.ajax({
                url: `tabla_resultados.php?prueba=${prueba}&r=${Date.now()}`,
                success: function(html) {

                    if (dt) {
                        dt.destroy();
                        dt = null;
                    }

                    $("#tabla").html(html);

                    dt = $("#tabla-aspirantes").DataTable({
                        responsive: true,
                        order: [[ 2, 'desc' ]],
                        pageLength: 15,
                        dom: 'rtip',
                        language: {
                            search: "",
                            info: "Mostrando _START_ a _END_ de _TOTAL_ aspirantes",
                            infoEmpty: "No hay aspirantes",
                            infoFiltered: "(filtrado de _MAX_)",
                            paginate: {
                                previous: "Anterior",
                                next: "Siguiente"
                            }
                        }
                    });

                    // aplicar búsqueda
                    const txt = localStorage.getItem("searchtxt") || "";
                    $("#search").val(txt);
                    dt.search(txt).draw();
                }
            });
            if ($.fn.DataTable.isDataTable("#tabla-aspirantes")) {
                $("#tabla-aspirantes").DataTable().destroy();
            }
        }

        $("#filtro_prueba").on("change", loadTabla);

        $("#search").on("keyup", function() {
            localStorage.setItem("searchtxt", this.value);
            if (dt) dt.search(this.value).draw();
        });

        loadTabla();
    </script>

</body>

</html>