<!-- 
    Listado de los usuarios que están dados de alta en la base de datos, sean administradores o aspirantes
    Para cada usuario se muestra:
        - Nombre y Apellidos
        - Rol
        - User 
        - Contraseña
        - Si ha realizado la prueba Cleaver o la prueba 16PF
        - Cúantos intentos lleva de haber realizado alguna de esas dos pruebas
        - Boton para editar su informacion
        - Boton para desactivar el acceso a algun usuario

    Para la edición de la informacion de cada usuario se usa modal_edicion_usuarios.php
    Para eliminar un usuario se usa modal_eliminacion_usuario.php
-->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Usuarios</title>
    <link rel="icon" href="img/icoc.png" type="image/x-icon">
    <link rel="stylesheet" href="css/usuarios.css">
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
                onclick="window.location.href = 'panel_admin.php';">
                <i class="bi bi-arrow-left"></i>
                <span class="d-none d-md-inline">Regresar</span>
            </button>
        </div>

        <div class="col-lg-10 col-md-8 col-sm-12 text-center">
            <h3 class="m-0">Usuarios</h3>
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

    <div class="container my-4" id="PreguntasCleaver">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold text-center">Gestión de Usuarios</h4>
        </div>
        <div class="d-flex flex-wrap justify-content-between gap-2 mb-3">
            <div>
                <select id="filtro_usuarios" class="form-select">
                    <option value="all">Usuarios: Todos</option>
                    <option value="aspirante">Aspirantes</option>
                    <option value="admin">Administradores</option>
                </select>
            </div>
            <div class="input-group" style="max-width:420px;">
                <input id="search" class="form-control" placeholder="Buscar por nombre o usuario...">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
            </div>

        </div>
        <div id="tabla" class="table-responsive shadow-sm rounded">
            <table id="tabla-usuarios"></table>
        </div>
    </div>

    <?php include("modal_edicion_usuarios.php"); ?>
    <?php include("modal_eliminacion_usuario.php"); ?>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>

    <script>
        function eliminarUsuario(id) {
            document.getElementById('delete_id_usuario').value = id;

            const modal = new bootstrap.Modal(
                document.getElementById('modalEliminarUsuario')
            );
            modal.show();
        }
    </script>
    <script>
        let dt = null;

        function loadTabla() {
            const tipo_user = document.getElementById("filtro_usuarios").value;

            $.ajax({
                url: `tabla_usuarios.php?tipo_user=${tipo_user}&r=${Date.now()}`,
                success: function(html) {

                    if (dt) {
                        dt.destroy();
                        dt = null;
                    }

                    $("#tabla").html(html);

                    dt = $("#tabla-usuarios").DataTable({
                        responsive: true,
                        order: [[ 3, 'desc' ]],
                        columnDefs: [{
                                width: "45px",
                                targets: 6
                            }, 
                            {
                                width: "45px",
                                targets: 8
                            },
                            {
                                width: "120px",
                                targets: 0
                            }
                        ],
                        pageLength: 15,
                        dom: 'rtip',
                        language: {
                            search: "",
                            info: "Mostrando _START_ a _END_ de _TOTAL_ usuarios",
                            infoEmpty: "No hay usuarios",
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
            if ($.fn.DataTable.isDataTable("#tabla-usuarios")) {
                $("#tabla-usuarios").DataTable().destroy();
            }
        }

        $("#filtro_usuarios").on("change", loadTabla);

        $("#search").on("keyup", function() {
            localStorage.setItem("searchtxt", this.value);
            if (dt) dt.search(this.value).draw();
        });

        loadTabla();
    </script>

</body>

</html>