<!--
    Modal para agregar una pregunta a la prueba 16PF
-->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar pregunta 16PF</title>
</head>

<body>

    <div class="modal fade" id="modalpregunta16pf" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Agregar pregunta 16PF</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="guardar_pregunta_16pf.php" method="POST">
                    <div class="modal-body">

                        <!-- Pregunta -->
                        <div class="mb-3">
                            <label class="form-label fw-medium">Pregunta</label>
                            <textarea name="pregunta" class="form-control" rows="2" required></textarea>
                        </div>

                        <!-- Factor -->
                        <div class="mb-3">
                            <label class="form-label fw-medium">Factor (16PF)</label>
                            <select name="factor" class="form-select" required>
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
                                    placeholder="Texto de opción 1" required>
                            </div>
                            <div class="col-md-4">
                                <select name="valor1" class="form-select" required>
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
                                    placeholder="Texto de opción 2" required>
                            </div>
                            <div class="col-md-4">
                                <select name="valor2" class="form-select" required>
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
                                    placeholder="Texto de opción 3" required>
                            </div>
                            <div class="col-md-4">
                                <select name="valor3" class="form-select" required>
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
                            Guardar pregunta
                        </button>
                    </div>

                </form>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>