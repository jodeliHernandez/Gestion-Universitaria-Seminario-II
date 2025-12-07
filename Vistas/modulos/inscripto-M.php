<?php
$exp = explode("/", $_GET["url"]);

if ($_SESSION["id_carrera"] != $exp[1]) {
    echo '<script>window.location = "http://localhost/universidad/inicio";</script>';
    return;
}
?>

<div class="content-wrapper" style="background-color: #f8f9fc; padding: 20px;">
    
    <section class="content">
        <div class="box" style="border-top: 3px solid #4e73df; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
            <div class="box-body" style="padding: 25px;">
                <?php
                $exp = explode("/", $_GET["url"]);
                $columna = "id";
                $valor = $exp[2];
                $materia = MateriasC::VerMaterias2C($columna, $valor);
                ?>

                <div style="text-align: center; margin-bottom: 30px;">
                    <h2 style="color: #2d3748; font-size: 24px; font-weight: 600; margin-bottom: 10px;">
                        <?php echo $materia["nombre"]; ?>
                    </h2>
                    <div style="border-bottom: 2px solid #eaeaea; margin: 0 auto; width: 100px;"></div>
                </div>

                <div class="row" style="margin-bottom: 20px;">
                    <div class="col-md-6 col-xs-12" style="margin-bottom: 20px;">
                        <div style="background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); height: 100%;">
                            <h3 style="color: #4a5568; font-size: 16px; font-weight: 600; margin-bottom: 15px; border-bottom: 1px solid #eaeaea; padding-bottom: 10px;">
                                Información de la Materia
                            </h3>
                            <p style="margin-bottom: 10px;"><strong>Código:</strong> <?php echo $materia["codigo"]; ?></p>
                            <p style="margin-bottom: 10px;"><strong>Grado:</strong> <?php echo $materia["grado"]; ?></p>
                            <p><strong>Tipo:</strong> <?php echo $materia["tipo"]; ?></p>
                        </div>
                    </div>

                    <div class="col-md-6 col-xs-12">
                        <div style="background-color: white; padding: 20px; border-radius: 8px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); height: 100%;">
                            <?php
                            $columna = "id_materia";
                            $valor = $exp[2];
                            $insC = MateriasC::VerInscMateriasC($columna, $valor);
                            $inscrito = false;

                            foreach ($insC as $key => $C) {
                                if ($C["id_alumno"] == $_SESSION["id"]) {
                                    $inscrito = true;
                                    $columna = "id";
                                    $valor = $C["id_comision"];
                                    $comision = MateriasC::VerComisiones2C($columna, $valor);
                            ?>
                            <h3 style="color: #4a5568; font-size: 16px; font-weight: 600; margin-bottom: 15px; border-bottom: 1px solid #eaeaea; padding-bottom: 10px;">
                                Tu Comisión Actual
                            </h3>
                            <p style="margin-bottom: 15px; font-size: 18px; font-weight: 500;">
                                <?php echo $comision["dias"]; ?> - <?php echo $comision["horario"]; ?>
                            </p>
                            
                            <div style="background-color: #f0fdf4; padding: 15px; border-radius: 6px; border-left: 4px solid #10b981; margin-bottom: 20px;">
                                <p style="margin: 0; color: #065f46; font-weight: 500;">
                                    Ya estás inscripto en esta materia
                                </p>
                            </div>

                            <div style="display: flex; gap: 15px; flex-wrap: wrap;">
                                <a href="http://localhost/universidad/inscripto-M/<?php echo $exp[1]; ?>/<?php echo $exp[2]; ?>/<?php echo $C["id"]; ?>" 
                                   style="display: inline-block; padding: 10px 20px; background-color: #ef4444; color: white; 
                                          border-radius: 6px; text-decoration: none; font-weight: 500; transition: all 0.3s;">
                                    Dar de Baja
                                </a>
                                
                                <a href="http://localhost/universidad/Vistas/modulos/evaluacion.php?materia=<?php echo $materia["id"]; ?>" 
                                   style="display: inline-block; padding: 10px 20px; background-color: #10b981; color: white; 
                                          border-radius: 6px; text-decoration: none; font-weight: 500; transition: all 0.3s;">
                                    Gestión de Evaluación
                                </a>
                            </div>
                            <?php
                                }
                            }

                            if (!$inscrito) {
                                echo '<div style="background-color: #f8fafc; padding: 20px; border-radius: 6px; text-align: center;">
                                        <p style="margin: 0; color: #4b5563;">No estás inscripto en esta materia</p>
                                      </div>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<?php
$borrarI = new MateriasC();
$borrarI->BorrarInscMC();
?>