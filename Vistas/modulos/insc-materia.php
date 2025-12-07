<?php
$exp = explode("/", $_GET["url"]);

if($_SESSION["id_carrera"] != $exp[1]){
    echo '<script>window.location = "http://localhost/universidad/inicio";</script>';
    return;
}

$columna = "id_materia";
$valor = $exp[2];
$ins = MateriasC::VerInscMateriasC($columna, $valor);

foreach ($ins as $key => $m) {
    if($m["id_materia"] == $exp[2] && $m["id_alumno"] == $_SESSION["id"]){
        echo '<script>window.location = "http://localhost/universidad/inscripto-M/'.$exp[1].'/'.$exp[2].'";</script>';
    }
}
?>

<div class="content-wrapper" style="background-color: #f5f7fa; min-height: 100vh; padding: 20px;">
    
    <section class="content">
        <div style="max-width: 1000px; margin: 0 auto;">
            <div style="background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.08); overflow: hidden;">
                <div style="background: #4e73df; padding: 20px; color: white;">
                    <h2 style="margin: 0; font-size: 22px; font-weight: 500;">Inscripción a Materia</h2>
                </div>
                
                <form method="post" style="padding: 25px;">
                    <?php
                    $exp = explode("/", $_GET["url"]);
                    $columna = "id";
                    $valor = $exp[2];
                    $materia = MateriasC::VerMaterias2C($columna, $valor);
                    ?>

                    <div style="margin-bottom: 25px; padding-bottom: 20px; border-bottom: 1px solid #eaeaea;">
                        <h3 style="margin: 0 0 15px 0; font-size: 20px; color: #2d3748;"><?php echo $materia["nombre"]; ?></h3>
                        
                        <div style="display: flex; gap: 20px; flex-wrap: wrap;">
                            <div style="flex: 1; min-width: 200px;">
                                <p style="margin: 5px 0; color: #4a5568;"><strong>Código:</strong> <?php echo $materia["codigo"]; ?></p>
                                <p style="margin: 5px 0; color: #4a5568;"><strong>Grado:</strong> <?php echo $materia["grado"]; ?></p>
                                <p style="margin: 5px 0; color: #4a5568;"><strong>Tipo:</strong> <?php echo $materia["tipo"]; ?></p>
                            </div>
                        </div>
                    </div>

                    <input type="hidden" name="id_alumno" value="<?php echo $_SESSION["id"]; ?>">
                    <input type="hidden" name="id_materia" value="<?php echo $materia["id"]; ?>">

                    <div style="margin-bottom: 20px;">
                        <h3 style="margin: 0 0 15px 0; font-size: 18px; color: #2d3748;">Comisiones Disponibles</h3>
                        
                        <div style="background: #f8fafc; padding: 15px; border-radius: 6px; margin-bottom: 20px; border: 1px solid #e2e8f0;">
                            <p style="margin: 0; color: #4a5568; font-style: italic;">* Solo se podrá inscribir a una Comisión por única vez.</p>
                        </div>

                        <?php
                        $columna = "id_materia";
                        $valor = $exp[2];
                        $comisiones = MateriasC::VerComisionesC($columna, $valor);
                        $comisionesDisponibles = 0;

                        foreach ($comisiones as $key => $value) {
                            $columna = "id_comision";
                            $valor = $value["id"];
                            $insc = MateriasC::VerInscMateriasC($columna, $valor);
                            
                            if(count($insc) < $value["c_maxima"]){
                                $lugares = ($value["c_maxima"] - count($insc));
                                $comisionesDisponibles++;
                        ?>
                        <div style="margin-bottom: 10px; padding: 15px; border: 1px solid #e2e8f0; border-radius: 6px; background: white;">
                            <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                                <input type="radio" name="id_comision" value="<?php echo $value["id"]; ?>" required 
                                       style="width: 18px; height: 18px;">
                                <div>
                                    <div style="font-weight: 500; color: #2d3748;"><?php echo $value["dias"]; ?> - <?php echo $value["horario"]; ?></div>
                                    <div style="font-size: 14px; color: #4e73df;">Lugares disponibles: <?php echo $lugares; ?></div>
                                </div>
                            </label>
                        </div>
                        <?php
                            }
                        }

                        if($comisionesDisponibles == 0){
                            echo '<div style="padding: 20px; text-align: center; background: #fef2f2; border-radius: 6px; border: 1px solid #fee2e2;">
                                    <p style="margin: 0; color: #dc2626;">No hay comisiones disponibles en este momento</p>
                                  </div>';
                        }
                        ?>
                    </div>

                    <div style="text-align: center; margin-top: 20px;">
                        <button type="submit" 
                                style="padding: 12px 30px; background: #4e73df; color: white; 
                                       border: none; border-radius: 6px; font-size: 16px; 
                                       font-weight: 500; cursor: pointer;
                                       box-shadow: 0 2px 8px rgba(78, 115, 223, 0.3);">
                            Inscribirse
                        </button>
                    </div>

                    <?php
                    $inscribir = new MateriasC();
                    $inscribir->InscribirMateriaC();
                    ?>
                </form>
            </div>
        </div>
    </section>
</div>