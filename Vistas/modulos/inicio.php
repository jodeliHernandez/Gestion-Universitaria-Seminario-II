<!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
  <!-- Content Header (Page header) - Estilo limpio -->
  <section class="content-header">
    <h1>
      <i class="fa fa-calendar-alt text-primary"></i> Calendario Académico
      <small class="text-muted">Gestión del cuatrimestre actual</small>
    </h1>
    <ol class="breadcrumb">
      <li><a href="#"><i class="fa fa-home text-primary"></i> Inicio</a></li>
      <li class="active text-gray">Panel</li>
    </ol>
  </section>

  <!-- Main content -->
  <section class="content">
    <!-- Box principal - Estilo minimalista -->
    <div class="box box-default">
      <div class="box-header with-border">
        <h3 class="box-title text-primary">
          <i class="fa fa-info-circle"></i> Información Académica
        </h3>
        
        <?php if($_SESSION["rol"] == "Administrador"): ?>
          <div class="box-tools pull-right">
            <a href="Editar-Inicio" class="btn btn-sm btn-primary" data-toggle="tooltip" title="Editar configuración">
              <i class="fa fa-cog"></i>
            </a>
          </div>
        <?php endif; ?>
      </div>
      
      <div class="box-body">
        <?php
        $columna = "id";
        $valor = 1;
        $resultado = AjustesC::VerAjustesC($columna, $valor);

        if ($resultado !== false && $resultado !== null): ?>
          <!-- Cuatrimestre actual - Destacado sutil -->
          <div class="alert alert-default-info">
            <h4 class="text-primary">
              <i class="fa fa-calendar-check"></i> Cuatrimestre Actual: 
              <strong><?= $resultado["cuatrimestre"] ?></strong>
            </h4>
          </div>
          
          <div class="row">
            <!-- Primer Cuatrimestre -->
            <div class="col-md-6 col-xs-12">
              <div class="panel panel-default">
                <div class="panel-heading">
                  <h3 class="panel-title text-primary">
                    <i class="fa fa-calendar-week"></i> 1er Cuatrimestre
                  </h3>
                </div>
                <div class="panel-body">
                  <div class="list-group">
                    <div class="list-group-item">
                      <div class="row">
                        <div class="col-xs-2 text-primary">
                          <i class="fa fa-play fa-2x"></i>
                        </div>
                        <div class="col-xs-10">
                          <h5 class="list-group-item-heading">Fecha de inicio</h5>
                          <p class="list-group-item-text"><?= $resultado["1_fecha_inicio"] ?></p>
                        </div>
                      </div>
                    </div>
                    <div class="list-group-item">
                      <div class="row">
                        <div class="col-xs-2 text-primary">
                          <i class="fa fa-flag-checkered fa-2x"></i>
                        </div>
                        <div class="col-xs-10">
                          <h5 class="list-group-item-heading">Fecha de fin</h5>
                          <p class="list-group-item-text"><?= $resultado["1_fecha_fin"] ?></p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Segundo Cuatrimestre -->
            <div class="col-md-6 col-xs-12">
              <div class="panel panel-default">
                <div class="panel-heading">
                  <h3 class="panel-title text-primary">
                    <i class="fa fa-calendar-week"></i> 2do Cuatrimestre
                  </h3>
                </div>
                <div class="panel-body">
                  <div class="list-group">
                    <div class="list-group-item">
                      <div class="row">
                        <div class="col-xs-2 text-primary">
                          <i class="fa fa-play fa-2x"></i>
                        </div>
                        <div class="col-xs-10">
                          <h5 class="list-group-item-heading">Fecha de inicio</h5>
                          <p class="list-group-item-text"><?= $resultado["2_fecha_inicio"] ?></p>
                        </div>
                      </div>
                    </div>
                    <div class="list-group-item">
                      <div class="row">
                        <div class="col-xs-2 text-primary">
                          <i class="fa fa-flag-checkered fa-2x"></i>
                        </div>
                        <div class="col-xs-10">
                          <h5 class="list-group-item-heading">Fecha de fin</h5>
                          <p class="list-group-item-text"><?= $resultado["2_fecha_fin"] ?></p>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <!-- Sección de Exámenes -->
          <div class="row">
            <div class="col-md-12">
              <div class="panel panel-default">
                <div class="panel-heading">
                  <h3 class="panel-title text-primary">
                    <i class="fa fa-calendar-day"></i> Períodos Importantes
                  </h3>
                </div>
                <div class="panel-body">
                  <div class="col-md-6">
                    <div class="panel panel-default border-left-primary">
                      <div class="panel-heading">
                        <h4 class="panel-title">
                          <i class="fa fa-calendar-times text-primary"></i> Exámenes
                        </h4>
                      </div>
                      <div class="panel-body">
                        <p><strong>Inicio:</strong> <?= $resultado["examenes_i"] ?></p>
                        <p><strong>Fin:</strong> <?= $resultado["examenes_f"] ?></p>
                      </div>
                    </div>
                  </div>
                  
                  <?php if($resultado["h_materias"] != 0): ?>
                  <div class="col-md-6">
                    <div class="panel panel-default border-left-success">
                      <div class="panel-heading">
                        <h4 class="panel-title">
                          <i class="fa fa-edit text-success"></i> Inscripción a Materias
                        </h4>
                      </div>
                      <div class="panel-body">
                        <p><strong>Inicio:</strong> <?= $resultado["materias_i"] ?></p>
                        <p><strong>Fin:</strong> <?= $resultado["materias_f"] ?></p>
                      </div>
                    </div>
                  </div>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
          
        <?php else: ?>
          <div class="alert alert-default-warning">
            <h4><i class="icon fa fa-exclamation-circle"></i> Configuración no disponible</h4>
            <p>No se encontraron ajustes para mostrar. Contacte al administrador.</p>
          </div>
        <?php endif; ?>
      </div>
      
      <?php if($_SESSION["rol"] == "Administrador"): ?>
      <div class="box-footer text-center">
        <a href="Editar-Inicio" class="btn btn-primary">
          <i class="fa fa-edit"></i> Editar Configuración
        </a>
      </div>
      <?php endif; ?>
    </div>
  </section>
</div>