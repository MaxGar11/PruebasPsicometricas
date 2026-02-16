<!-- 
    Modal para editar la información de un usuario
    Los campos son llenados gracias a la función editar_usuario() que recibe la información
    mediante javascript desde el listado de los usuarios en el archivo usuarios.php

    La logica de actualización de la información está contenida en el archivo actualizar_usuario.php

    El administrador tiene la opcion de además de modificar su información, poder habilitar de nuevo
    el poder contestar alguna prueba a los aspirantes, mediante el boton "Resetear Prueba", este boton
    solo está habilitado si el usuario seleccionado a realizado alguna prueba, la lógica de reseteo de prueba
    se encuentra en el archivo reset_prueba.php
-->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <!-- MODAL EDICIÓN USUARIO -->
    <div class="modal fade" id="modal_edicion_usuarios" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <!-- Header -->
                <div class="modal-header">
                    <h5 class="modal-title">Edición de Usuario</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <!-- Formulario -->
                <form action="actualizar_usuario.php" method="POST">

                    <div class="modal-body">

                        <p class="alert alert-info mb-3">
                            Edita los datos del usuario seleccionado.
                        </p>

                        <!-- ID oculto -->
                        <input type="hidden" name="id_usuario" id="edit_id_usuario">

                        <h6 class="mb-3">Datos del Usuario</h6>

                        <!-- Nombre y Apellidos -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Nombre</label>
                                <input type="text" name="nombre" id="edit_nombre"
                                    class="form-control" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Apellidos</label>
                                <input type="text" name="apellidos" id="edit_apellidos"
                                    class="form-control" required>
                            </div>
                        </div>

                        <!-- Usuario -->
                        <div class="mb-3">
                            <label class="form-label">Usuario</label>
                            <input type="text" name="usuario" id="edit_usuario"
                                class="form-control" required>
                        </div>

                        <!-- Rol y Sexo -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Rol</label>
                                <select name="rol" id="edit_rol" class="form-select" required>
                                    <option value="aspirante">Aspirante</option>
                                    <option value="admin">Administrador</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Sexo</label>
                                <select name="sexo" id="edit_sexo" class="form-select" required>
                                    <option value="M">Masculino</option>
                                    <option value="F">Femenino</option>
                                </select>
                            </div>
                        </div>

                        <!-- Contraseña opcional -->
                        <div class="mb-3">
                            <label class="form-label">Contraseña</label>

                            <div class="input-group">
                                <input type="password"
                                    name="password"
                                    id="edit_password"
                                    class="form-control"
                                    placeholder="Nueva contraseña (opcional)">

                                <button type="button"
                                    class="btn btn-outline-secondary"
                                    onclick="togglePassword('edit_password', this)">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>

                            <small class="text-muted">
                                Déjalo vacío si no deseas cambiar la contraseña
                            </small>
                        </div>
                        <hr>
                        <h7 class="mb-3 fw-semibold">Pruebas de Reclutamiento</h7>
                        <hr>
                        <!-- Prueba Cleaver (Habilitar) -->
                        <div class="mb-3">
                            <label class="form-label">Prueba Cleaver</label>
                            <select name="cleaver_realizado" id="edit_cleaver_realizado" class="form-select" disabled>
                                <option value="0">No completado</option>
                                <option value="1">Completado</option>
                            </select>
                            <button type="button"
                                class="btn btn-sm btn-success mt-2"
                                id="btnresetCleaver"
                                onclick="resetearPrueba(
                                    document.getElementById('edit_id_usuario').value,
                                    'cleaver'
                                )">
                                Resetear Prueba Cleaver
                            </button>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Prueba 16PF</label>
                            <select name="16pf_realizado" id="edit_16pf_realizado" class="form-select" disabled>
                                <option value="0">No completado</option>
                                <option value="1">Completado</option>
                            </select>
                            <button type="button"
                                class="btn btn-sm btn-success mt-2"
                                id="btnreset16pf"
                                onclick="resetearPrueba(
                                    document.getElementById('edit_id_usuario').value,
                                    '16pf'
                                )">
                                Resetear Prueba 16PF
                            </button>
                        </div>

                    </div>

                    <!-- Footer -->
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-danger"
                            data-bs-dismiss="modal">
                            Cancelar
                        </button>
                        <button type="submit" class="btn btn-success">
                            Guardar cambios
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editar_usuario(id, nombre, apellidos, sexo, rol, usuario, password, cleaver_realizado, pf_realizado) {
            document.getElementById('edit_id_usuario').value = id;
            document.getElementById('edit_nombre').value = nombre;
            document.getElementById('edit_apellidos').value = apellidos;
            document.getElementById('edit_sexo').value = sexo;
            document.getElementById('edit_rol').value = rol;
            document.getElementById('edit_usuario').value = usuario;
            document.getElementById('edit_password').value = password;
            document.getElementById('edit_cleaver_realizado').value = cleaver_realizado;
            document.getElementById('edit_16pf_realizado').value = pf_realizado;

            if (cleaver_realizado === 0) {
                document.getElementById('btnresetCleaver').disabled = true;
            } else {
                document.getElementById('btnresetCleaver').disabled = false;
            }

            if (pf_realizado === 0) {
                document.getElementById('btnreset16pf').disabled = true;
            } else {
                document.getElementById('btnreset16pf').disabled = false;
            }
        }

        function togglePassword(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');

            if (input.type === "password") {
                input.type = "text";
                icon.classList.remove("bi-eye");
                icon.classList.add("bi-eye-slash");
            } else {
                input.type = "password";
                icon.classList.remove("bi-eye-slash");
                icon.classList.add("bi-eye");
            }
        }

        function resetearPrueba(idUsuario, tipo) {
            Swal.fire({
                title: '¿Resetear prueba?',
                text: 'Se eliminarán todas las respuestas del aspirante',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Sí, resetear',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href =
                        `reset_prueba.php?id=${idUsuario}&tipo=${tipo}`;
                }
            });
        }
    </script>

</body>

</html>