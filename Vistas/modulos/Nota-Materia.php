<?php
$exp = explode("/", $_GET["url"]);
$columna = "id_materia";
$valor = $exp[2];
$nota = MateriasC::VerNotasC($columna, $valor);

if ($_SESSION["rol"] != "Administrador") {
    echo '<script>window.location = "http://localhost/universidad/inicio";</script>';
    return;
}

foreach ($nota as $key => $EN) {
    if ($EN["id_materia"] == $exp[3] && $EN["libreta"] == $exp[2]) {
        echo '<script>window.location = "http://localhost/universidad/Editar-Nota/' . $exp[3] . '/' . $exp[2] . '/' . $EN["id"] . '";</script>';
        return;
    }
}
?>

<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <div class="box box-primary">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-graduation-cap"></i> Registro de Calificaciones</h3>
                    </div>
                    <div class="box-body">
                        <form method="post" id="notasForm">
                            <?php
                            $exp = explode("/", $_GET["url"]);
                            $columna = "libreta";
                            $valor = $exp[2];
                            $estudiante = UsuariosC::VerUsuariosC($columna, $valor);
                            ?>
                            
                            <div class="well" style="background-color: #f8f8f8; border-left: 4px solid #3c8dbc;">
                                <h4 style="margin-top: 0;"><i class="fa fa-user" style="color: #3c8dbc;"></i> 
                                    <strong>Alumno:</strong> <?php echo $estudiante["apellido"] . ' ' . $estudiante["nombre"]; ?>
                                </h4>
                                <p><strong>Matrícula:</strong> <?php echo $estudiante["libreta"]; ?></p>
                                
                                <input type="hidden" name="id_alumno" value="<?php echo $estudiante['id']; ?>">
                                <input type="hidden" name="libreta" value="<?php echo $estudiante['libreta']; ?>">
                                <input type="hidden" name="id_carrera" value="<?php echo $exp[1]; ?>">
                            </div>

                            <?php
                            $columna = "id";
                            $valor = $exp[3];
                            $materia = MateriasC::VerMaterias2C($columna, $valor);
                            ?>
                            
                            <div class="well" style="background-color: #f8f8f8; border-left: 4px solid #3c8dbc; margin-top: 15px;">
                                <h4 style="margin-top: 0;"><i class="fa fa-book" style="color: #3c8dbc;"></i> 
                                    <strong>Materia:</strong> <?php echo $materia["nombre"]; ?>
                                </h4>
                                <input type="hidden" name="id_materia" value="<?php echo $materia['id']; ?>">
                            </div>

                            <div class="row" style="margin-top: 20px;">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Fecha:</label>
                                        <div class="input-group">
                                            <span class="input-group-addon"><i class="fa fa-calendar"></i></span>
                                            <input type="date" class="form-control input-lg" name="fecha" required>
                                        </div>
                                    </div>

                                    <div class="form-group">
                                        <label>Profesor:</label>
                                        <input type="text" class="form-control input-lg" name="profesor" placeholder="Ingrese el profesor" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Estado:</label>
                                        <select class="form-control input-lg" name="estado" required>
                                            <option value="">Seleccionar estado...</option>
                                            <option value="No Cursada">No Cursada</option>
                                            <option value="Aprobado">Aprobado</option>
                                            <option value="Regular">Regular</option>
                                            <option value="Desaprobado">Desaprobado</option>
                                        </select>
                                    </div>

                                    <div class="form-group">
                                        <label>Nota Final:</label>
                                        <input type="text" class="form-control input-lg" name="nota_final" placeholder="Ingrese la nota final" required>
                                    </div>
                                </div>
                            </div>

                            <div class="text-right" style="margin-top: 20px;">
                                <button class="btn btn-primary btn-lg" type="submit" style="padding: 10px 25px;">
                                    <i class="fa fa-save"></i> Guardar Nota
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php
$notas = new MateriasC();
$notas->ColocarNotaC();
?>

<script>
$(document).ready(function() {
    // Manejar el envío del formulario
    $('#notasForm').on('submit', function(e) {
        // Validación adicional si es necesaria
        // Redirección después de guardar
        setTimeout(function() {
            window.location.href = 'http://localhost/universidad/Estudiantes/Ver-Plan/<?php echo $exp[1]; ?>/<?php echo $exp[2]; ?>';
        }, 1000);
    });
});
</script>