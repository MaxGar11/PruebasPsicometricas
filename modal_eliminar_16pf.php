<!-- 
    Modal de eliminación bloque de pregunta de prueba 16PF
    Redirecciona a la logica de eliminacion contenida en el archivo ekiminar_pregunta16pf.php
-->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="modal fade" id="modalEliminar16pf" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Eliminar pregunta</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="eliminar_pregunta16pf.php" method="POST">
                    <div class="modal-body">
                        <p>¿Deseas eliminar esta pregunta?</p>

                        <input type="hidden" name="id_pregunta" id="delete_id_16pf">
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancelar
                        </button>
                        <button type="submit" class="btn btn-danger">
                            Eliminar
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>


</body>

</html>