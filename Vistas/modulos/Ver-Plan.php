<?php
if ($_SESSION["rol"] != "Administrador") {
    echo '<script>window.location = "http://localhost/universidad/inicio";</script>';
    return;
}

$exp = explode("/", $_GET["url"]);
$id_carrera = $exp[2];
$libreta = $exp[3];

$estudiante = UsuariosC::VerUsuariosC("libreta", $libreta);
$materias = MateriasC::VerMateriasPorCarreraC($id_carrera);

// Obtener información de la carrera para el encabezado
$columna = "id";
$valor = $id_carrera;
$carrera = CarrerasC::VerCarreras2C($columna, $valor);
?>

<div class="content-wrapper">
    <section class="content-header">
        <div class="row">
            <div class="col-md-12">
                <div class="page-header" style="margin: 15px 0 20px; padding-bottom: 10px; border-bottom: 1px solid #d2d6de;">
                    <h1 style="font-size: 24px; margin: 0; color: #333;">
                        <i class="fas fa-user-graduate text-primary"></i> Plan de Estudios del Estudiante
                        <small style="font-size: 18px; color: #666;">
                            <?= htmlspecialchars($estudiante["apellido"] . " " . $estudiante["nombre"] . " - Libreta: " . $estudiante["libreta"]) ?>
                        </small>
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
                            <i class="fas fa-book-open text-primary"></i> Materias de <?= htmlspecialchars($carrera["nombre"]) ?>
                        </h3>
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool" data-widget="collapse">
                                <i class="fas fa-minus text-primary"></i>
                            </button>
                        </div>
                    </div>
                    <div class="box-body" style="padding: 15px;">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped table-bordered" style="font-size: 14px;">
                                <thead style="background-color: #3c8dbc; color: white;">
                                    <tr>
                                        <th style="width: 10%; padding: 12px 8px;" class="text-center">Código</th>
                                        <th style="width: 35%; padding: 12px 8px;">Nombre</th>
                                        <th style="width: 10%; padding: 12px 8px;" class="text-center">Grado</th>
                                        <th style="width: 15%; padding: 12px 8px;" class="text-center">Cuatrimestre</th>
                                        <th style="width: 10%; padding: 12px 8px;" class="text-center">Nota</th>
                                        <th style="width: 10%; padding: 12px 8px;" class="text-center">Estado</th>
                                        <th style="width: 10%; padding: 12px 8px;" class="text-center">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($materias as $materia) {
                                        $nota = MateriasC::VerNotaPorAlumnoMateriaC($estudiante["id"], $materia["id"]);
                                        
                                        echo '<tr>';
                                        echo '<td class="text-center" style="padding: 12px 8px;">' . htmlspecialchars($materia["codigo"]) . '</td>';
                                        echo '<td style="padding: 12px 8px;">' . htmlspecialchars($materia["nombre"]) . '</td>';
                                        echo '<td class="text-center" style="padding: 12px 8px;">' . htmlspecialchars($materia["grado"]) . '</td>';
                                        echo '<td class="text-center" style="padding: 12px 8px;">' . htmlspecialchars($materia["tipo"]) . '</td>';

                                        if ($nota) {
                                            $badgeClass = '';
                                            $estado = strtolower($nota["estado"]);
                                            
                                            switch ($estado) {
                                                case 'aprobado': 
                                                    $badgeClass = 'badge-success';
                                                    $colorFondo = '#d4edda';
                                                    $colorTexto = '#155724';
                                                    break;
                                                case 'desaprobado': 
                                                    $badgeClass = 'badge-danger';
                                                    $colorFondo = '#f8d7da';
                                                    $colorTexto = '#721c24';
                                                    break;
                                                case 'regular': 
                                                    $badgeClass = 'badge-warning';
                                                    $colorFondo = '#fff3cd';
                                                    $colorTexto = '#856404';
                                                    break;
                                                case 'no cursada': 
                                                    $badgeClass = 'badge-secondary';
                                                    $colorFondo = '#e2e3e5';
                                                    $colorTexto = '#383d41';
                                                    break;
                                                default: 
                                                    $badgeClass = 'badge-primary';
                                                    $colorFondo = '#cce5ff';
                                                    $colorTexto = '#004085';
                                            }

                                            echo '<td class="text-center" style="padding: 12px 8px; font-weight: bold;">' . htmlspecialchars($nota["nota_final"]) . '</td>';
                                            echo '<td class="text-center" style="padding: 12px 8px; background-color: '.$colorFondo.'; color: '.$colorTexto.'; font-weight: bold;">';
                                            echo '<span class="badge ' . $badgeClass . '" style="font-size:13px; padding:6px 10px; display:inline-block; min-width:80px;">';
                                            echo htmlspecialchars($nota["estado"]);
                                            echo '</span></td>';
                                            
                                            echo '<td class="text-center" style="padding: 12px 8px;">';
                                            echo '<a class="btn btn-sm btn-warning" href="http://localhost/universidad/Editar-Nota/' . $id_carrera . '/' . $libreta . '/' . $materia["id"] . '/' . $nota["id"] . '">';
                                            echo '<i class="fas fa-edit"></i> Editar</a></td>';
                                        } else {
                                            echo '<td class="text-center" style="padding: 12px 8px;">-</td>';
                                            echo '<td class="text-center" style="padding: 12px 8px;">';
                                            echo '<span class="badge badge-light" style="font-size:13px; padding:6px 10px; display:inline-block; min-width:80px;">';
                                            echo 'Sin calificar</span></td>';
                                            
                                            echo '<td class="text-center" style="padding: 12px 8px;">';
                                            echo '<a class="btn btn-sm btn-success" href="http://localhost/universidad/Nota-Materia/' . $id_carrera . '/' . $libreta . '/' . $materia["id"] . '">';
                                            echo '<i class="fas fa-plus"></i> Añadir</a></td>';
                                        }

                                        echo '</tr>';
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
    .badge-success {
        background-color: #28a745;
        color: white;
    }
    .badge-danger {
        background-color: #dc3545;
        color: white;
    }
    .badge-warning {
        background-color: #ffc107;
        color: #212529;
    }
    .badge-secondary {
        background-color: #6c757d;
        color: white;
    }
    .badge-primary {
        background-color: #007bff;
        color: white;
    }
    .badge-light {
        background-color: #f8f9fa;
        color: #212529;
    }
    .btn-sm {
        padding: 5px 10px;
        font-size: 12px;
        line-height: 1.5;
    }
    .box-primary {
        border-top-color: #3c8dbc;
    }
</style>