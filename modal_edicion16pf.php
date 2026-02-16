<!--
    Modal de edición de preguntas de la prueba 16PF
    Este modal recibe los campos obtenidos por el crud_preguntas2.php mediante javascript
    con la funcion editar16pf que llena los campos del formulario del modal

    La lógica para la actualización de la pregunta se encuentra en el archivo actualizar_pregunta_16pf.php
-->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar pregunta 16PF</title>
</head>

<body>

    <div class="modal fade" id="modal_edicion16pf" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Editar pregunta 16PF</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="actualizar_pregunta_16pf.php" method="POST">
                    <div class="modal-body">
                        <!--
                    <p class="alert alert-info">
                        Edita la pregunta, el factor y los valores de sus opciones.
                    </p>
                    -->
                        <!-- ID pregunta (oculto) -->
                        <input type="hidden" name="id_pregunta" id="edit_id">

                        <!-- IDs de opciones (ocultos) -->
                        <input type="hidden" name="id_opcion1" id="edit_id_op1">
                        <input type="hidden" name="id_opcion2" id="edit_id_op2">
                        <input type="hidden" name="id_opcion3" id="edit_id_op3">

                        <!-- Orden -->
                        <div class="mb-3">
                            <label class="form-label fw-medium">Orden de la pregunta</label>
                            <input type="number" class="form-control" id="edit_orden" disabled>
                        </div>

                        <!-- Pregunta -->
                        <div class="mb-3">
                            <label class="form-label fw-medium">Pregunta</label>
                            <textarea name="pregunta" class="form-control"
                                id="edit_pregunta" rows="2" required></textarea>
                        </div>

                        <!-- Factor -->
                        <div class="mb-3">
                            <label class="form-label fw-medium">Factor (16PF)</label>
                            <select name="factor" class="form-select" id="edit_factor" required>
                                <option value="">Seleccione un factor</option>
                                <option value="A">A – Afabilidad</option>
                                <option value="B">B – Razonamiento</option>
                                <option value="C">C – Estabilidad emocional</option>
                                <option value="E">E – Dominancia</option>
                                <option value="F">F – Animación</option>
                                <option value="G">G – Atención a normas</option>
                                <option value="H">H – Atrevimiento social</option>
                                <option value="I">I – Sensibilidad</option>
                                <option value="L">L – Vigilancia</option>
                                <option value="M">M – Abstracción</option>
                                <option value="N">N – Privacidad</option>
                                <option value="O">O – Aprensión</option>
                                <option value="Q1">Q1 – Apertura al cambio</option>
                                <option value="Q2">Q2 – Autosuficiencia</option>
                                <option value="Q3">Q3 – Perfeccionismo</option>
                                <option value="Q4">Q4 – Tensión</option>
                            </select>
                        </div>

                        <hr>

                        <!-- Opciones -->
                        <h6 class="text-center">Opciones y valores</h6>
                        <hr>

                        <!-- Opción 1 -->
                        <div class="row mb-2">
                            <div class="col-md-8">
                                <input type="text" name="opcion1" class="form-control"
                                    id="edit_op1" placeholder="Texto de opción 1" required>
                            </div>
                            <div class="col-md-4">
                                <select name="valor1" class="form-select" id="edit_val1" required>
                                    <option value="">Valor</option>
                                    <option value="0">0</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                </select>
                            </div>
                        </div>

                        <!-- Opción 2 -->
                        <div class="row mb-2">
                            <div class="col-md-8">
                                <input type="text" name="opcion2" class="form-control"
                                    id="edit_op2" placeholder="Texto de opción 2" required>
                            </div>
                            <div class="col-md-4">
                                <select name="valor2" class="form-select" id="edit_val2" required>
                                    <option value="">Valor</option>
                                    <option value="0">0</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                </select>
                            </div>
                        </div>

                        <!-- Opción 3 -->
                        <div class="row mb-2">
                            <div class="col-md-8">
                                <input type="text" name="opcion3" class="form-control"
                                    id="edit_op3" placeholder="Texto de opción 3" required>
                            </div>
                            <div class="col-md-4">
                                <select name="valor3" class="form-select" id="edit_val3" required>
                                    <option value="">Valor</option>
                                    <option value="0">0</option>
                                    <option value="1">1</option>
                                    <option value="2">2</option>
                                </select>
                            </div>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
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
        function editar16pf(id, orden, pregunta, factor,
            id_op1, op1, val1,
            id_op2, op2, val2,
            id_op3, op3, val3) {

            // Datos de la pregunta
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_orden').value = orden;
            document.getElementById('edit_pregunta').value = pregunta;
            document.getElementById('edit_factor').value = factor;

            // Opción 1
            document.getElementById('edit_id_op1').value = id_op1;
            document.getElementById('edit_op1').value = op1;
            document.getElementById('edit_val1').value = val1 || '';

            // Opción 2
            document.getElementById('edit_id_op2').value = id_op2;
            document.getElementById('edit_op2').value = op2;
            document.getElementById('edit_val2').value = val2 || '';

            // Opción 3
            document.getElementById('edit_id_op3').value = id_op3;
            document.getElementById('edit_op3').value = op3;
            document.getElementById('edit_val3').value = val3 || '';
        }
    </script>

</body>

</html>