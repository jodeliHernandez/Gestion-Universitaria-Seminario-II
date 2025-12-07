<?php
if ($_SESSION["rol"] != "Administrador") {
    echo '<script>
    window.location = "inicio";
    </script>';
    return;
}
?>

<div class="content-wrapper" style="background-color: #f9f9f9;">

    <section class="content-header" style="padding: 20px 15px 10px;">
        <h1 style="margin: 0; font-size: 28px; color: #3c8dbc; font-weight: 500;">
            <i class="fa fa-graduation-cap" style="margin-right: 10px;"></i> Gestor de Carreras Universitarias
        </h1>
        <ol class="breadcrumb" style="padding: 8px 15px; background-color: #fff; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <li><a href="inicio"><i class="fa fa-home"></i> Inicio</a></li>
            <li class="active">Carreras Universitarias</li>
        </ol>
    </section>

    <section class="content" style="padding: 15px;">

        <div class="box" style="border-top: 3px solid #3c8dbc; border-radius: 6px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
            <div class="box-header" style="background-color: #fff; padding: 20px; border-bottom: 1px solid #eee; border-top-left-radius: 6px; border-top-right-radius: 6px;">
                <h3 class="box-title" style="font-size: 18px; color: #555; margin-bottom: 15px;">
                    <i class="fa fa-plus-circle" style="margin-right: 8px; color: #3c8dbc;"></i> Agregar Nueva Carrera
                </h3>
                
                <form method="post" class="form-inline">
                    <div class="form-group" style="margin-right: 10px; width: 70%;">
                        <div class="input-group" style="width: 100%;">
                            <span class="input-group-addon" style="background-color: #f4f4f4; border-color: #ddd;">
                                <i class="fa fa-book" style="color: #555;"></i>
                            </span>
                            <input type="text" name="carrera" class="form-control" placeholder="Ingresar nombre de la carrera" required 
                                   style="border-radius: 4px; height: 42px; box-shadow: inset 0 1px 2px rgba(0,0,0,0.1);">
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" style="height: 42px; border-radius: 4px; font-weight: 500; letter-spacing: 0.5px; box-shadow: 0 2px 5px rgba(60,141,188,0.3);">
                        <i class="fa fa-save" style="margin-right: 5px;"></i> Crear Carrera
                    </button>
                </form>

                <?php
                $crearCarrera = new CarrerasC();
                $crearCarrera->CrearCarreraC();
                ?>
            </div>

            <div class="box-body" style="padding: 0;">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover" style="margin-bottom: 0;">
                        <thead style="background-color: #3c8dbc; color: #fff;">
                            <tr>
                                <th style="width: 10%; text-align: center;">Código</th>
                                <th style="width: 50%;">Nombre</th>
                                <th style="width: 40%; text-align: center;">Acciones</th>
                            </tr>
                        </thead>
                        
                        <tbody>
                            <?php
                            $resultado = CarrerasC::VerCarrerasC();
                            foreach ($resultado as $key => $value) {
                                echo '<tr>
                                    <td style="text-align: center; vertical-align: middle; font-weight: 600; color: #555;">' . $value["id"] . '</td>
                                    <td style="vertical-align: middle;">
                                        <i class="fa fa-graduation-cap" style="margin-right: 8px; color: #3c8dbc;"></i>
                                        ' . $value["nombre"] . '
                                    </td>
                                    <td style="text-align: center; vertical-align: middle;">
                                        <div class="btn-group" style="display: flex; justify-content: center; gap: 5px;">
                                            <a href="Editar-Carrera/' . $value["id"] . '" class="btn btn-sm btn-success" style="border-radius: 4px; padding: 5px 12px; min-width: 80px;">
                                                <i class="fa fa-edit" style="margin-right: 5px;"></i> Editar
                                            </a>
                                            
                                            <a href="Carreras/' . $value["id"] . '" class="btn btn-sm btn-danger" style="border-radius: 4px; padding: 5px 12px; min-width: 80px;">
                                                <i class="fa fa-trash" style="margin-right: 5px;"></i> Borrar
                                            </a>
                                            
                                            <a href="Crear-Materias/' . $value["id"] . '" class="btn btn-sm btn-warning" style="border-radius: 4px; padding: 5px 12px; min-width: 80px;">
                                                <i class="fa fa-book" style="margin-right: 5px;"></i> Materias
                                            </a>
                                            
                                            <a href="Estudiantes/' . $value["id"] . '" class="btn btn-sm btn-primary" style="border-radius: 4px; padding: 5px 12px; min-width: 80px;">
                                                <i class="fa fa-users" style="margin-right: 5px;"></i> Estudiantes
                                            </a>
                                        </div>
                                    </td>
                                </tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="box-footer" style="background-color: #f9f9f9; border-bottom-left-radius: 6px; border-bottom-right-radius: 6px; padding: 15px 20px; border-top: 1px solid #eee;">
                <small style="color: #777;">
                    <i class="fa fa-info-circle" style="margin-right: 5px; color: #3c8dbc;"></i>
                    Total de carreras registradas: <?php echo count($resultado); ?>
                </small>
            </div>
        </div>

    </section>

</div>

<?php
$borrarCarrera = new CarrerasC();
$borrarCarrera->BorrarCarrerasC();
?>

<style>
    .btn-sm {
        transition: all 0.2s ease;
        position: relative;
        overflow: hidden;
    }
    
    .btn-sm:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .btn-sm::after {
        content: "";
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: rgba(255,255,255,0.1);
        transform: rotate(30deg);
        transition: all 0.3s;
    }
    
    .btn-sm:hover::after {
        left: 100%;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(60, 141, 188, 0.05);
    }
    
    .input-group-addon {
        transition: all 0.3s;
    }
    
    .form-control:focus + .input-group-addon {
        background-color: #3c8dbc;
        color: white;
        border-color: #3c8dbc;
    }
</style>