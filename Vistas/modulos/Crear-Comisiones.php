<?php
if($_SESSION["rol"] != "Administrador"){
    echo '<script>window.location = "inicio";</script>';
    return;
}
?>

<div class="content-wrapper" style="background-color: #f9f9f9;">
    <section class="content" style="padding: 20px;">
        <div class="box" style="border-top: 3px solid #3c8dbc; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <div class="box-body" style="padding: 20px;">
                <?php
                $exp = explode("/", $_GET["url"]);
                $columna = "id";
                $valor = $exp[1];
                $materia = MateriasC::VerMaterias2C($columna, $valor);

                echo '<div class="page-header" style="border-bottom: 1px solid #eee; margin-bottom: 20px;">
                        <h2 style="margin-top: 0; color: #555; font-size: 22px;">
                            <i class="fa fa-book" style="margin-right: 10px; color: #3c8dbc;"></i> 
                            Comisiones de la Materia: <strong style="color: #3c8dbc;">'.$materia["nombre"].'</strong>
                        </h2>
                      </div>';
                ?>

                <div class="row">
                    <div class="col-md-12 col-xs-12">
                        <button class="btn btn-primary" data-toggle="modal" data-target="#CrearComision" style="margin-bottom: 20px;">
                            <i class="fa fa-plus" style="margin-right: 5px;"></i> Crear Comisión
                        </button>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" style="margin-bottom: 0;">
                                <thead style="background-color: #f5f5f5;">
                                    <tr>
                                        <th style="width: 10%;">N°</th>
                                        <th style="width: 20%;">Cupo Máximo</th>
                                        <th style="width: 20%;">Días</th>
                                        <th style="width: 20%;">Horario</th>
                                        <th style="width: 30%;">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $columna = "id_materia";
                                    $valor = $exp[1];
                                    $comisiones = MateriasC::VerComisionesC($columna, $valor);

                                    foreach ($comisiones as $value) {
                                        echo '<tr>
                                                <td>'.$value["numero"].'</td>
                                                <td>'.$value["c_maxima"].'</td>
                                                <td>'.$value["dias"].'</td>
                                                <td>'.$value["horario"].'</td>
                                                <td>
                                                    <a href="http://localhost/universidad/tcpdf/pdf/Inscriptos-Materia.php/'.$exp[1].'/'.$value["id"].'" target="_blank" class="btn btn-xs btn-primary" style="margin-right: 5px;">
                                                        <i class="fa fa-file-pdf-o" style="margin-right: 5px;"></i> PDF
                                                    </a>
                                                    <button class="btn btn-xs btn-danger BorrarComision" data-id="'.$value["id"].'" data-materia="'.$exp[1].'">
                                                        <i class="fa fa-trash" style="margin-right: 5px;"></i> Borrar
                                                    </button>
                                                </td>
                                              </tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal para crear comisión (sin cambios estructurales) -->
<div class="modal fade" id="CrearComision">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="box-body" style="padding: 20px;">

                    <div class="form-group">
                        <label>Número:</label>
                        <input type="number" class="form-control" name="numero" required>
                        <?php echo '<input type="hidden" name="id_materia" value="'.$exp[1].'" required>'; ?>
                    </div>

                    <div class="form-group">
                        <label>Cantidad Máxima de Alumnos:</label>
                        <input type="number" class="form-control" name="c_maxima" required>
                    </div>

                    <div class="form-group">
                        <label>Días:</label>
                        <input type="text" class="form-control" name="dias" required>
                    </div>

                    <div class="form-group">
                        <label>Horario:</label>
                        <input type="text" class="form-control" name="horario" required>
                    </div>

                </div>

                <div class="modal-footer" style="padding: 15px 20px; background-color: #f9f9f9; border-top: 1px solid #eee;">
                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Crear</button>
                </div>

                <?php
                $crearC = new MateriasC();
                $crearC->CrearComisionC();
                ?>
            </form>
        </div>
    </div>
</div>

<?php
$borrarC = new MateriasC();
$borrarC->BorrarComisionC();
?>

<script>
// Script original sin modificaciones
document.querySelectorAll(".BorrarComision").forEach(button => {
    button.addEventListener("click", () => {
        const idComision = button.getAttribute("data-id");
        const idMateria = button.getAttribute("data-materia");

        if (confirm("¿Estás seguro que quieres borrar esta comisión?")) {
            window.location = `http://localhost/universidad/Crear-Comisiones/${idMateria}?Mid=${idComision}&Cid=${idMateria}`;
        }
    });
});
</script>

<style>
    /* Estilos mínimos que no afectan funcionalidad */
    .btn {
        border-radius: 3px;
        padding: 6px 12px;
    }
    .btn-primary {
        background-color: #3c8dbc;
        border-color: #367fa9;
    }
    .btn-danger {
        background-color: #d33724;
        border-color: #c23321;
    }
    .table {
        border-radius: 4px;
        overflow: hidden;
    }
    .table thead {
        background-color: #f5f5f5;
    }
    .modal-content {
        border-radius: 4px;
    }
</style>