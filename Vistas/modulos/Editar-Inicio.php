<?php
if($_SESSION["rol"] != "Administrador"){
    echo '<script>window.location = "inicio";</script>';
    return;
}
?>

<div class="content-wrapper" style="background-color: #f8fafc;">
  <section class="content" style="padding: 20px;">
    <div class="box" style="border-top: 3px solid #4e73df; border-radius: 8px; box-shadow: 0 4px 20px rgba(0,0,0,0.08);">
      <div class="box-body" style="padding: 30px;">
        <div class="row">
          <div class="col-md-6 col-xs-12">
            <?php
            $columna = "id";
            $valor = 1;
            $resultado = AjustesC::VerAjustesC($columna, $valor);

            if ($resultado !== false && $resultado !== null) {
              echo '<div class="current-semester" style="background-color: #4e73df; color: white; padding: 15px; border-radius: 6px; margin-bottom: 25px; text-align: center;">
                      <h2 style="margin: 0; font-weight: 600; font-size: 22px;">
                        <i class="fa fa-calendar-alt" style="margin-right: 10px;"></i>
                        Cuatrimestre Actual: <span style="font-weight: 700;">'.$resultado["cuatrimestre"].'</span>
                      </h2>
                    </div>';
            ?>

            <div class="semester-selector" style="display: flex; gap: 15px; margin-bottom: 30px;">
              <form method="post" style="flex: 1;">
                <button type="submit" class="btn btn-block" style="background-color: #1cc88a; color: white; padding: 12px; border-radius: 6px; font-weight: 600; border: none; transition: all 0.3s; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                  <i class="fa fa-arrow-circle-right" style="margin-right: 8px;"></i> 1er Cuatrimestre
                </button>
                <input type="hidden" name="cuatrimestreA" value="1er Cuatrimestre">
                <?php
                  $cuatrimestre = new AjustesC();
                  $cuatrimestre->CambiarCuatrimestreC();
                ?>
              </form>
              
              <form method="post" style="flex: 1;">
                <button type="submit" class="btn btn-block" style="background-color: #36b9cc; color: white; padding: 12px; border-radius: 6px; font-weight: 600; border: none; transition: all 0.3s; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                  <i class="fa fa-arrow-circle-right" style="margin-right: 8px;"></i> 2do Cuatrimestre
                </button>
                <input type="hidden" name="cuatrimestreA" value="2do Cuatrimestre">
                <?php
                  $cuatrimestre = new AjustesC();
                  $cuatrimestre->CambiarCuatrimestreC();
                ?>
              </form>
            </div>

            <form method="post">
              <div class="date-section" style="background-color: white; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <h2 style="color: #4e73df; border-bottom: 2px solid #f8f9fc; padding-bottom: 10px; margin-top: 0; font-size: 20px;">
                  <i class="fa fa-calendar-check" style="margin-right: 10px;"></i>1er Cuatrimestre
                </h2>
                <div class="form-group" style="margin-bottom: 15px;">
                  <label style="display: block; color: #5a5c69; margin-bottom: 5px; font-weight: 500;">Inicio:</label>
                  <input type="text" class="form-control" name="1_fecha_inicio" value="<?php echo htmlspecialchars($resultado['1_fecha_inicio']); ?>" style="border-radius: 6px; padding: 10px 15px; border: 1px solid #e3e6f0; width: 100%;">
                </div>
                <div class="form-group">
                  <label style="display: block; color: #5a5c69; margin-bottom: 5px; font-weight: 500;">Fin:</label>
                  <input type="text" class="form-control" name="1_fecha_fin" value="<?php echo htmlspecialchars($resultado['1_fecha_fin']); ?>" style="border-radius: 6px; padding: 10px 15px; border: 1px solid #e3e6f0; width: 100%;">
                </div>
              </div>

              <div class="date-section" style="background-color: white; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <h2 style="color: #4e73df; border-bottom: 2px solid #f8f9fc; padding-bottom: 10px; margin-top: 0; font-size: 20px;">
                  <i class="fa fa-calendar-check" style="margin-right: 10px;"></i>2do Cuatrimestre
                </h2>
                <div class="form-group" style="margin-bottom: 15px;">
                  <label style="display: block; color: #5a5c69; margin-bottom: 5px; font-weight: 500;">Inicio:</label>
                  <input type="text" class="form-control" name="2_fecha_inicio" value="<?php echo htmlspecialchars($resultado['2_fecha_inicio']); ?>" style="border-radius: 6px; padding: 10px 15px; border: 1px solid #e3e6f0; width: 100%;">
                </div>
                <div class="form-group">
                  <label style="display: block; color: #5a5c69; margin-bottom: 5px; font-weight: 500;">Fin:</label>
                  <input type="text" class="form-control" name="2_fecha_fin" value="<?php echo htmlspecialchars($resultado['2_fecha_fin']); ?>" style="border-radius: 6px; padding: 10px 15px; border: 1px solid #e3e6f0; width: 100%;">
                </div>
              </div>
          </div>

          <div class="col-xs-12 col-md-6">
              <div class="date-section" style="background-color: white; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <h2 style="color: #e74a3b; border-bottom: 2px solid #f8f9fc; padding-bottom: 10px; margin-top: 0; font-size: 20px;">
                  <i class="fa fa-calendar-times" style="margin-right: 10px;"></i>Fechas de Exámenes
                </h2>
                <div class="form-group" style="margin-bottom: 15px;">
                  <label style="display: block; color: #5a5c69; margin-bottom: 5px; font-weight: 500;">Desde:</label>
                  <input type="text" class="form-control" name="examenes_i" value="<?php echo htmlspecialchars($resultado['examenes_i']); ?>" style="border-radius: 6px; padding: 10px 15px; border: 1px solid #e3e6f0; width: 100%;">
                </div>
                <div class="form-group">
                  <label style="display: block; color: #5a5c69; margin-bottom: 5px; font-weight: 500;">Hasta:</label>
                  <input type="text" class="form-control" name="examenes_f" value="<?php echo htmlspecialchars($resultado['examenes_f']); ?>" style="border-radius: 6px; padding: 10px 15px; border: 1px solid #e3e6f0; width: 100%;">
                </div>
              </div>

              <div class="date-section" style="background-color: white; border-radius: 8px; padding: 20px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <h2 style="color: #1cc88a; border-bottom: 2px solid #f8f9fc; padding-bottom: 10px; margin-top: 0; font-size: 20px;">
                  <i class="fa fa-calendar-plus" style="margin-right: 10px;"></i>Inscripción a Materias
                </h2>
                <div class="form-group" style="margin-bottom: 15px;">
                  <label style="display: block; color: #5a5c69; margin-bottom: 5px; font-weight: 500;">Desde:</label>
                  <input type="text" class="form-control" name="materias_i" value="<?php echo htmlspecialchars($resultado['materias_i']); ?>" style="border-radius: 6px; padding: 10px 15px; border: 1px solid #e3e6f0; width: 100%;">
                </div>
                <div class="form-group">
                  <label style="display: block; color: #5a5c69; margin-bottom: 5px; font-weight: 500;">Hasta:</label>
                  <input type="text" class="form-control" name="materias_f" value="<?php echo htmlspecialchars($resultado['materias_f']); ?>" style="border-radius: 6px; padding: 10px 15px; border: 1px solid #e3e6f0; width: 100%;">
                </div>
              </div>

              <button type="submit" class="btn btn-block" style="background-color: #4e73df; color: white; padding: 15px; border-radius: 6px; font-weight: 600; border: none; transition: all 0.3s; box-shadow: 0 4px 15px rgba(78, 115, 223, 0.3); font-size: 16px;">
                <i class="fa fa-save" style="margin-right: 10px;"></i> GUARDAR CAMBIOS
              </button>
              <?php
                $guardarAjustes = new AjustesC();
                $guardarAjustes->ActualizarAjustesC();
              ?>
            </form>

            <?php
            } else {
              echo '<div class="alert alert-warning" style="background-color: #f6c23e; color: #fff; border-radius: 6px; padding: 15px; text-align: center;">
                      <i class="fa fa-exclamation-triangle" style="margin-right: 10px;"></i> No se encontraron ajustes para mostrar.
                    </div>';
            }
            ?>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>