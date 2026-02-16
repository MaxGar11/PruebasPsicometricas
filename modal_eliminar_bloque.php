<!-- 
    Modal de eliminación bloque de pregunta Cleaver
    Redirecciona a la logica de eliminacion contenida en el archivo eliminar_preguntaCleaver.php
-->

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <div class="modal fade" id="modalEliminarBloque" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title">Eliminar bloque</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <form action="eliminar_preguntaCleaver.php" method="POST">
                    <div class="modal-body">
                        <p>¿Deseas eliminar este bloque?</p>

                        <input type="hidden" name="id_bloque" id="delete_id_bloque">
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