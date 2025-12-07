<div class="content-wrapper" style="background-color: #f8fafc; min-height: 100vh; padding: 20px;">
    
    <section class="content-header" style="margin-bottom: 30px;">
        <?php
        $columna = "id";
        $valor = $_SESSION["id_carrera"];
        $carrera = CarrerasC::VerCarreras2C($columna, $valor);
        ?>
        
        <div style="margin-bottom: 20px;">
            <h1 style="margin: 0; font-size: 24px; color: #2d3748; font-weight: 600; border-bottom: 2px solid #4e73df; padding-bottom: 10px; display: inline-block;">
                Materias de la Carrera: <?php echo $carrera["nombre"]; ?>
            </h1>
        </div>
    </section>

    <section class="content">
        <div style="background: white; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.05); overflow: hidden;">
            <div style="padding: 20px;">
                <?php
                $columna = "id";
                $valor = 1;
                $ajustes = AjustesC::VerAjustesC($columna, $valor);

                if($ajustes["h_materias"] != 0){
                ?>
                <div class="table-responsive">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead>
                            <tr style="background-color: #f7fafc; border-bottom: 2px solid #e2e8f0;">
                                <th style="padding: 12px 15px; text-align: left; color: #4a5568; font-weight: 600; font-size: 14px;">Código</th>
                                <th style="padding: 12px 15px; text-align: left; color: #4a5568; font-weight: 600; font-size: 14px;">Nombre</th>
                                <th style="padding: 12px 15px; text-align: left; color: #4a5568; font-weight: 600; font-size: 14px;">Grado</th>
                                <th style="padding: 12px 15px; text-align: left; color: #4a5568; font-weight: 600; font-size: 14px;">Tipo</th>
                                <th style="padding: 12px 15px; text-align: right; color: #4a5568; font-weight: 600; font-size: 14px;">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $materias = MateriasC::VerMateriasConComisionesC($_SESSION["id_carrera"]);
                            $mostradas = false;
                            
                            foreach ($materias as $materia) {
                                // Filtrar por cuatrimestre según ajustes
                                if ($ajustes["cuatrimestre"] != "2do Cuatrimestre" && $materia["tipo"] == "2do Cuatrimestre") continue;
                                if ($ajustes["cuatrimestre"] == "2do Cuatrimestre" && $materia["tipo"] != "2do Cuatrimestre") continue;
                                
                                $mostradas = true;
                            ?>
                            <tr style="border-bottom: 1px solid #e2e8f0;">
                                <td style="padding: 12px 15px; color: #2d3748; font-weight: 500;"><?php echo $materia["codigo"]; ?></td>
                                <td style="padding: 12px 15px; color: #2d3748;"><?php echo $materia["nombre"]; ?></td>
                                <td style="padding: 12px 15px; color: #2d3748;"><?php echo $materia["grado"]; ?></td>
                                <td style="padding: 12px 15px; color: #2d3748;">
                                    <span style="display: inline-block; padding: 4px 8px; border-radius: 4px; 
                                          background-color: <?php echo ($materia["tipo"] == "Anual") ? '#e6f7ff' : '#f0f7e6'; ?>; 
                                          color: <?php echo ($materia["tipo"] == "Anual") ? '#0066cc' : '#228b22'; ?>;">
                                        <?php echo $materia["tipo"]; ?>
                                    </span>
                                </td>
                                <td style="padding: 12px 15px; text-align: right;">
                                    <a href="http://localhost/universidad/insc-materia/<?php echo $_SESSION["id_carrera"]; ?>/<?php echo $materia["id"]; ?>" 
                                       style="display: inline-block; 
                                              background-color: #4e73df; color: white; 
                                              padding: 8px 15px; border-radius: 6px; 
                                              text-decoration: none; font-size: 14px;
                                              transition: all 0.3s ease;">
                                        Ver Detalles
                                    </a>
                                </td>
                            </tr>
                            <?php
                            }
                            
                            if (!$mostradas) {
                                echo '<tr>
                                        <td colspan="5" style="padding: 20px; text-align: center; color: #718096;">
                                            No hay materias disponibles para este cuatrimestre
                                        </td>
                                      </tr>';
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <?php
                } else {
                ?>
                <div style="background-color: #fff3cd; padding: 15px; border-radius: 6px; margin: 20px 0;">
                    <h3 style="margin: 0; color: #856404; font-size: 16px;">Aún no están habilitadas las fechas de inscripciones a materias</h3>
                </div>
                <?php
                }
                ?>
            </div>
        </div>
    </section>
</div>