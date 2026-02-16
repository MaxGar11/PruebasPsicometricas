<!--
    Modal para agregar una pregunta a la prueba Cleaver
-->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="modal fade" id="modalpreguntaCleaver" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Agregar bloque Cleaver</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form id="formCleaverAdd" action="guardar_pregunta_cleaver.php" method="POST">

                    <div class="modal-body">

                        <p class="alert alert-info">
                            Cada opción puede aportar un factor distinto cuando se marca como
                            <strong>MÁS</strong> o <strong>MENOS</strong>.
                        </p>

                        <h6 class="text-center">Opciones del bloque</h6>
                        <hr>

                        <div class="row fw-medium text-center mb-2">
                            <div class="col-6">Texto de la Opción</div>
                            <div class="col-3">Factor MÁS</div>
                            <div class="col-3">Factor MENOS</div>
                        </div>

                        <?php for ($i = 1; $i <= 4; $i++): ?>
                            <div class="row mb-2">
                                <div class="col-6">
                                    <input type="text" name="opcion<?= $i ?>" class="form-control" required>
                                </div>

                                <div class="col-3">
                                    <select name="factor_m<?= $i ?>" class="form-select">
                                        <option value="">—</option>
                                        <option value="I">I</option>
                                        <option value="S">S</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                    </select>
                                </div>

                                <div class="col-3">
                                    <select name="factor_l<?= $i ?>" class="form-select">
                                        <option value="">—</option>
                                        <option value="I">I</option>
                                        <option value="S">S</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                    </select>
                                </div>
                            </div>
                        <?php endfor; ?>

                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">
                            Cancelar
                        </button>
                        <button type="submit" class="btn btn-success">
                            Guardar bloque
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>