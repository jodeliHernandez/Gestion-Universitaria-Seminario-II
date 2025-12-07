<?php
if ($_SESSION["rol"] != "Administrador") {
    echo '<script>
        window.location = "http://localhost/universidad/inicio";
    </script>';
    return;
}
?>

<div class="content-wrapper" style="background-color: #f8f9fc; padding: 20px;">
    
    <section class="content">
        
        <div class="box" style="border-top: 3px solid #4e73df; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
            
            <div class="box-body" style="padding: 30px;">
                
                <form method="post">

                    <?php
                    $exp = explode("/", $_GET["url"]);

                    $id_carrera = $exp[1];
                    $libreta = $exp[2];
                    $id_materia = $exp[3];
                    $id_nota = $exp[4] ?? null;

                    $estudiante = UsuariosC::VerUsuariosC("libreta", $libreta);
                    $materia = MateriasC::VerMaterias2C("id", $id_materia);
                    $resultado = $id_nota ? MateriasC::VerNotas2C("id", $id_nota) : null;
                    ?>

                    <div class="header-info" style="background-color: #4e73df; color: white; padding: 20px; border-radius: 6px; margin-bottom: 30px;">
                        <h2 style="margin: 0 0 10px 0; font-size: 22px; font-weight: 600;">
                            <i class="fas fa-user-graduate" style="margin-right: 10px;"></i>
                            Alumno: <?php echo $estudiante["apellido"].' '.$estudiante["nombre"]; ?> 
                            <span style="font-weight: 400;">(Libreta: <?php echo $estudiante["libreta"]; ?>)</span>
                        </h2>
                        <h2 style="margin: 0; font-size: 20px; font-weight: 500;">
                            <i class="fas fa-book" style="margin-right: 10px;"></i>
                            Materia: <?php echo $materia["nombre"]; ?>
                        </h2>
                    </div>

                    <input type="hidden" name="id_alumno" value="<?php echo $estudiante["id"]; ?>">
                    <input type="hidden" name="libreta" value="<?php echo $estudiante["libreta"]; ?>">
                    <input type="hidden" name="id_carrera" value="<?php echo $id_carrera; ?>">
                    <input type="hidden" name="id_materia" value="<?php echo $id_materia; ?>">
                    <input type="hidden" name="nota_id" value="<?php echo $resultado["id"] ?? 0; ?>">

                    <div class="row">
                        
                        <div class="col-md-6 col-xs-12">
                            
                            <div class="form-group" style="margin-bottom: 25px;">
                                <label style="display: block; color: #5a5c69; font-weight: 600; margin-bottom: 8px; font-size: 16px;">
                                    <i class="far fa-calendar-alt" style="margin-right: 8px; color: #4e73df;"></i>Fecha:
                                </label>
                                <input type="date" class="form-control" name="fecha" 
                                       value="<?php echo $resultado["fecha"] ?? ''; ?>" 
                                       style="border-radius: 6px; padding: 12px; border: 1px solid #e3e6f0; width: 100%;">
                            </div>

                            <div class="form-group" style="margin-bottom: 25px;">
                                <label style="display: block; color: #5a5c69; font-weight: 600; margin-bottom: 8px; font-size: 16px;">
                                    <i class="fas fa-chalkboard-teacher" style="margin-right: 8px; color: #4e73df;"></i>Profesor:
                                </label>
                                <input type="text" class="form-control" name="profesor" 
                                       value="<?php echo $resultado["profesor"] ?? ''; ?>" 
                                       style="border-radius: 6px; padding: 12px; border: 1px solid #e3e6f0; width: 100%;">
                            </div>

                        </div>

                        <div class="col-md-6 col-xs-12">
                            
                            <div class="form-group" style="margin-bottom: 25px;">
                                <label style="display: block; color: #5a5c69; font-weight: 600; margin-bottom: 8px; font-size: 16px;">
                                    <i class="fas fa-check-circle" style="margin-right: 8px; color: #4e73df;"></i>Estado:
                                </label>
                                <select class="form-control" name="estado" id="estadoSelect"
                                        style="border-radius: 6px; padding: 12px; border: 1px solid #e3e6f0; width: 100%; height: 46px; font-size: 16px;">
                                    
                                    <option value="" disabled <?php echo empty($resultado["estado"]) ? 'selected' : ''; ?>>Seleccionar...</option>
                                    <option value="No Cursada" <?php echo (isset($resultado["estado"]) && $resultado["estado"] == "No Cursada") ? 'selected' : ''; ?>>No Cursada</option>
                                    <option value="Aprobado" <?php echo (isset($resultado["estado"]) && $resultado["estado"] == "Aprobado") ? 'selected' : ''; ?>>Aprobado</option>
                                    <option value="Regular" <?php echo (isset($resultado["estado"]) && $resultado["estado"] == "Regular") ? 'selected' : ''; ?>>Regular</option>
                                    <option value="Desaprobado" <?php echo (isset($resultado["estado"]) && $resultado["estado"] == "Desaprobado") ? 'selected' : ''; ?>>Desaprobado</option>

                                </select>
                            </div>

                            <div class="form-group" style="margin-bottom: 30px;">
                                <label style="display: block; color: #5a5c69; font-weight: 600; margin-bottom: 8px; font-size: 16px;">
                                    <i class="fas fa-star" style="margin-right: 8px; color: #4e73df;"></i>Nota Final:
                                </label>
                                <input type="text" class="form-control" name="nota_final" 
                                       value="<?php echo $resultado["nota_final"] ?? ''; ?>" 
                                       style="border-radius: 6px; padding: 12px; border: 1px solid #e3e6f0; width: 100%;">
                            </div>

                            <button class="btn btn-primary btn-block" type="submit" 
                                    style="padding: 14px; font-size: 16px; font-weight: 600; border-radius: 6px; border: none; background-color: #4e73df; box-shadow: 0 4px 15px rgba(78, 115, 223, 0.3);">
                                <i class="fas fa-save" style="margin-right: 10px;"></i> GUARDAR NOTA
                            </button>

                        </div>

                    </div>

                    <?php
                    $notas = new MateriasC();
                    $notas->CambiarNotaC();
                    ?>

                </form>

            </div>

        </div>

    </section>

</div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const estadoSelect = document.getElementById('estadoSelect');
    
    function actualizarEstilo() {
        const valor = estadoSelect.value;
        
        // Resetear estilos primero
        estadoSelect.style.backgroundColor = '#ffffff';
        estadoSelect.style.color = '#495057';
        estadoSelect.style.borderColor = '#e3e6f0';
        estadoSelect.style.fontWeight = '400';

        // Aplicar estilos según el valor seleccionado
        switch(valor) {
            case 'Aprobado':
                estadoSelect.style.backgroundColor = '#e6f7e6';
                estadoSelect.style.color = '#1cc88a';
                estadoSelect.style.borderColor = '#1cc88a';
                estadoSelect.style.fontWeight = '600';
                break;
            case 'Desaprobado':
                estadoSelect.style.backgroundColor = '#fee6e6';
                estadoSelect.style.color = '#e74a3b';
                estadoSelect.style.borderColor = '#e74a3b';
                estadoSelect.style.fontWeight = '600';
                break;
            case 'Regular':
                estadoSelect.style.backgroundColor = '#fff8e6';
                estadoSelect.style.color = '#f6c23e';
                estadoSelect.style.borderColor = '#f6c23e';
                estadoSelect.style.fontWeight = '600';
                break;
            case 'No Cursada':
                estadoSelect.style.backgroundColor = '#f8f9fc';
                estadoSelect.style.color = '#858796';
                estadoSelect.style.borderColor = '#d1d3e2';
                estadoSelect.style.fontWeight = '600';
                break;
        }
    }
    
    // Configurar evento change
    estadoSelect.addEventListener('change', actualizarEstilo);
    
    // Aplicar estilo inicial
    actualizarEstilo();
  });
</script>