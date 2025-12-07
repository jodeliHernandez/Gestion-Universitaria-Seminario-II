<div class="content-wrapper">
    <section class="content-header">
        <div class="row">
            <div class="col-md-12">
                <div class="page-header" style="margin: 15px 0 20px; padding-bottom: 10px; border-bottom: 1px solid #d2d6de;">
                    <?php
                    $columna = "id";
                    $valor = $_SESSION["id_carrera"];
                    $carrera = CarrerasC::VerCarreras2C($columna, $valor);
                    ?>
                    <h1 style="font-size: 24px; margin: 0; color: #333;">
                        <i class="fa fa-graduation-cap text-primary"></i> Plan de Estudios
                        <small style="font-size: 18px; color: #666;"><?= htmlspecialchars($carrera["nombre"]) ?></small>
                    </h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header with-border" style="padding: 12px 15px; border-bottom: 1px solid #f4f4f4;">
                        <h3 class="box-title" style="font-size: 18px; color: #444;">
                            <i class="fa fa-list-alt text-primary"></i> Materias de la Carrera
                        </h3>
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool" data-widget="collapse">
                                <i class="fa fa-minus text-primary"></i>
                            </button>
                        </div>
                    </div>
                    <div class="box-body" style="padding: 15px;">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped" style="font-size: 14px;">
                                <thead style="background-color: #3c8dbc; color: white;">
                                    <tr>
                                        <th style="width: 8%; padding: 12px 8px;" class="text-center">Código</th>
                                        <th style="width: 35%; padding: 12px 8px;">Nombre</th>
                                        <th style="width: 8%; padding: 12px 8px;" class="text-center">Grado</th>
                                        <th style="width: 15%; padding: 12px 8px;" class="text-center">Tipo</th>
                                        <th style="width: 15%; padding: 12px 8px;" class="text-center">Programa</th>
                                        <th style="width: 19%; padding: 12px 8px;" class="text-center">Estado</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $resultado = MateriasC::VerMateriasC();
                                    $materiasMostradas = [];
                                    $sumaNotas = 0;
                                    $contadorNotas = 0;

                                    foreach ($resultado as $value) {
                                        if ($value["id_carrera"] == $_SESSION["id_carrera"]) {
                                            $clave = $value["codigo"].'-'.$value["nombre"];
                                            if (in_array($clave, $materiasMostradas)) continue;
                                            $materiasMostradas[] = $clave;

                                            echo '<tr>
                                                <td class="text-center" style="padding: 12px 8px;">'.htmlspecialchars($value["codigo"]).'</td>
                                                <td style="padding: 12px 8px;">'.htmlspecialchars($value["nombre"]).'</td>
                                                <td class="text-center" style="padding: 12px 8px;">'.htmlspecialchars($value["grado"]).'</td>
                                                <td class="text-center" style="padding: 12px 8px;">'.htmlspecialchars($value["tipo"]).'</td>';

                                            if (!empty($value["programa"])) {
                                                echo '<td class="text-center" style="padding: 12px 8px;">
                                                    <a href="'.htmlspecialchars($value["programa"]).'" class="btn btn-sm btn-primary" style="padding: 5px 10px; background-color: #3c8dbc; border-color: #367fa9;" download>
                                                        <i class="fa fa-file-pdf-o"></i> Programa
                                                    </a>
                                                </td>';
                                            } else {
                                                echo '<td class="text-center text-muted" style="padding: 12px 8px;">No disponible</td>';
                                            }

                                            // Buscar nota del alumno
                                            $columnaNota = "id_materia";
                                            $valorNota = $value["id"];
                                            $notas = MateriasC::VerNotasC($columnaNota, $valorNota);
                                            $notaAlumno = null;

                                            foreach ($notas as $N) {
                                                if ($N["id_alumno"] == $_SESSION["id"] && $N["id_materia"] == $value["id"]) {
                                                    $notaAlumno = $N;
                                                    break;
                                                }
                                            }

                                            if ($notaAlumno !== null) {
                                                $badgeClass = '';
                                                switch ($notaAlumno["estado"]) {
                                                    case 'Aprobado': $badgeClass = 'bg-green'; break;
                                                    case 'Regular': $badgeClass = 'bg-yellow'; break;
                                                    case 'Desaprobado': $badgeClass = 'bg-red'; break;
                                                    default: $badgeClass = 'bg-light-blue';
                                                }

                                                if (is_numeric($notaAlumno["nota_final"]) && $notaAlumno["nota_final"] > 0) {
                                                    $sumaNotas += floatval($notaAlumno["nota_final"]);
                                                    $contadorNotas++;
                                                }

                                                echo '<td class="text-center" style="padding: 12px 8px;">
                                                    <span class="badge '.$badgeClass.'" style="font-size:13px; padding:6px 10px; display:inline-block; min-width:80px;">
                                                        '.htmlspecialchars($notaAlumno["nota_final"]).' - '.htmlspecialchars($notaAlumno["estado"]).'
                                                    </span>
                                                </td>';
                                            } else {
                                                echo '<td class="text-center" style="padding: 12px 8px;">
                                                    <span class="badge bg-gray" style="font-size:13px; padding:6px 10px; display:inline-block; min-width:80px;">
                                                        Sin calificar
                                                    </span>
                                                </td>';
                                            }

                                            echo '</tr>';
                                        }
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="box-footer clearfix" style="padding: 12px 15px; background-color: #f9f9f9; border-top: 1px solid #f4f4f4;">
                        <div class="pull-right">
                            <?php
                            if ($contadorNotas > 0) {
                                $indiceAcademico = round($sumaNotas / $contadorNotas, 2);
                                echo '<h3 style="margin:0; font-size:16px;">
                                    <span class="badge bg-primary" style="font-size:15px; padding:8px 12px;">
                                        <i class="fa fa-star"></i> Índice Académico: '.$indiceAcademico.'
                                    </span>
                                </h3>';
                            } else {
                                echo '<h3 style="margin:0; font-size:16px;">
                                    <span class="badge bg-gray" style="font-size:15px; padding:8px 12px;">
                                        <i class="fa fa-star-o"></i> Índice Académico: No disponible
                                    </span>
                                </h3>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    .table > thead > tr > th {
        vertical-align: middle;
        font-weight: 600;
    }
    .table > tbody > tr > td {
        vertical-align: middle;
    }
    .table-striped > tbody > tr:nth-of-type(odd) {
        background-color: #f9f9f9;
    }
    .table-hover > tbody > tr:hover {
        background-color: #f5f5f5;
    }
    .text-primary {
        color: #3c8dbc;
    }
</style>