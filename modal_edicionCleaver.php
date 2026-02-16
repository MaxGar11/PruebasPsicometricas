<!--
    Modal de edición de preguntas de la prueba Cleaver
    Este modal recibe los campos obtenidos por el crud_preguntas2.php mediante javascript
    con la funcion editarCleaver que llena los campos del formulario del modal

    La lógica para la actualización de la pregunta se encuentra en el archivo actualizar_pregunta_Cleaver.php
-->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        .bloque-opciones {
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="modal fade" id="modal_edicionCleaver" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Editar bloque Cleaver</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="actualizar_pregunta_cleaver.php" method="POST">

                    <div class="modal-body">

                        <input type="hidden" name="id_bloque" id="cleaver_id">

                        <div class="mb-3">
                            <label class="form-label">Orden del bloque</label>
                            <input type="number" class="form-control" id="cleaver_orden" disabled>
                        </div>

                        <hr>

                        <div class="row fw-medium text-center mb-2">
                            <div class="col-6">Texto</div>
                            <div class="col-3">Factor MÁS</div>
                            <div class="col-3">Factor MENOS</div>
                        </div>

                        <?php for ($i = 1; $i <= 4; $i++): ?>
                            <input type="hidden" name="id_opcion<?= $i ?>" id="id_op<?= $i ?>">

                            <div class="row mb-2">
                                <div class="col-6">
                                    <input type="text"
                                        name="opcion<?= $i ?>"
                                        id="cleaver_op<?= $i ?>"
                                        class="form-control"
                                        required>
                                </div>

                                <div class="col-3">
                                    <select name="factor_m<?= $i ?>"
                                        id="cleaver_fm<?= $i ?>"
                                        class="form-select">
                                        <option value="">—</option>
                                        <option value="I">I</option>
                                        <option value="S">S</option>
                                        <option value="C">C</option>
                                        <option value="D">D</option>
                                    </select>
                                </div>

                                <div class="col-3">
                                    <select name="factor_l<?= $i ?>"
                                        id="cleaver_fl<?= $i ?>"
                                        class="form-select">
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
                            Guardar cambios
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>





    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function editarCleaver(
            id, orden,
            op1, fm1, fl1,
            op2, fm2, fl2,
            op3, fm3, fl3,
            op4, fm4, fl4,
            id1, id2, id3, id4
        ) {
            document.getElementById('cleaver_id').value = id;
            document.getElementById('cleaver_orden').value = orden;

            document.getElementById('cleaver_op1').value = op1;
            document.getElementById('cleaver_fm1').value = fm1 ?? '';
            document.getElementById('cleaver_fl1').value = fl1 ?? '';

            document.getElementById('cleaver_op2').value = op2;
            document.getElementById('cleaver_fm2').value = fm2 ?? '';
            document.getElementById('cleaver_fl2').value = fl2 ?? '';

            document.getElementById('cleaver_op3').value = op3;
            document.getElementById('cleaver_fm3').value = fm3 ?? '';
            document.getElementById('cleaver_fl3').value = fl3 ?? '';

            document.getElementById('cleaver_op4').value = op4;
            document.getElementById('cleaver_fm4').value = fm4 ?? '';
            document.getElementById('cleaver_fl4').value = fl4 ?? '';

            document.getElementById('id_op1').value = id1;
            document.getElementById('id_op2').value = id2;
            document.getElementById('id_op3').value = id3;
            document.getElementById('id_op4').value = id4;
        }
    </script>


</body>

</html>