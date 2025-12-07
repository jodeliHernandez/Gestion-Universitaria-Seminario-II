<?php
if($_SESSION["rol"] != "Administrador"){
    echo '<script>
    window.location = "inicio";
    </script>';
    return;
}
?>

<!-- SweetAlert2 CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

<div class="content-wrapper" style="background-color: #f9f9f9;">
    
    <section class="content-header" style="padding: 20px 15px 10px;">
        <h1 style="margin: 0; font-size: 28px; color: #3c8dbc; font-weight: 500;">
            <i class="fa fa-edit" style="margin-right: 10px;"></i> Editar Carrera Universitaria
        </h1>
        <ol class="breadcrumb" style="padding: 8px 15px; background-color: #fff; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
            <li><a href="inicio"><i class="fa fa-home"></i> Inicio</a></li>
            <li><a href="Carreras"><i class="fa fa-graduation-cap"></i> Carreras</a></li>
            <li class="active">Editar Carrera</li>
        </ol>
    </section>

    <section class="content" style="padding: 15px;">
        
        <div class="box" style="border-top: 3px solid #3c8dbc; border-radius: 6px; box-shadow: 0 2px 10px rgba(0,0,0,0.08);">
            
            <div class="box-header" style="background-color: #fff; padding: 15px 20px; border-bottom: 1px solid #eee; border-top-left-radius: 6px; border-top-right-radius: 6px;">
                <h3 class="box-title" style="font-size: 18px; color: #555;">
                    <i class="fa fa-pencil-square-o" style="margin-right: 8px; color: #3c8dbc;"></i> Formulario de Edición
                </h3>
            </div>
            
            <div class="box-body" style="padding: 20px;">
                <form method="post" id="formEditarCarrera">
                    <div class="row">
                        <div class="col-md-8 col-md-offset-2">
                            <?php
                            $editarCarrera = new CarrerasC();
                            $editarCarrera->EditarCarreraC();
                            $editarCarrera->ActualizarCarrerasC();
                            ?>
                            
                            <div class="form-group text-center" style="margin-top: 30px;">
                                <button type="submit" class="btn btn-primary" id="btnGuardar" style="border-radius: 4px; padding: 10px 30px; font-weight: 500; letter-spacing: 0.5px; box-shadow: 0 2px 5px rgba(60,141,188,0.3);">
                                    <i class="fa fa-floppy-o" style="margin-right: 8px;"></i> Guardar Cambios
                                </button>
                                
                                <a href="Carreras" class="btn btn-default" style="border-radius: 4px; padding: 10px 20px; margin-left: 10px;">
                                    <i class="fa fa-times" style="margin-right: 8px;"></i> Cancelar
                                </a>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
            
            <div class="box-footer" style="background-color: #f9f9f9; border-bottom-left-radius: 6px; border-bottom-right-radius: 6px; padding: 15px 20px; border-top: 1px solid #eee;">
                <small style="color: #777;">
                    <i class="fa fa-info-circle" style="margin-right: 5px; color: #3c8dbc;"></i>
                    Todos los campos son obligatorios
                </small>
            </div>
        </div>
    </section>
</div>

<!-- SweetAlert2 JS -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function() {
    // Mostrar notificación cuando se guardan los cambios
    <?php if(isset($_GET['success']) && $_GET['success'] == '1'): ?>
        Swal.fire({
            position: 'center',
            icon: 'success',
            title: '¡Los cambios se han guardado correctamente!',
            showConfirmButton: false,
            timer: 2000,
            background: '#fff',
            backdrop: `
                rgba(60,141,188,0.4)
                url("/universidad/Vistas/img/checkmark.gif")
                center top
                no-repeat
            `
        });
        
        // Cambiar texto del botón temporalmente
        $('#btnGuardar').html('<i class="fa fa-check" style="margin-right: 8px;"></i> Cambios Guardados');
        $('#btnGuardar').removeClass('btn-primary').addClass('btn-success');
        
        // Restaurar después de 3 segundos
        setTimeout(function() {
            $('#btnGuardar').html('<i class="fa fa-floppy-o" style="margin-right: 8px;"></i> Guardar Cambios');
            $('#btnGuardar').removeClass('btn-success').addClass('btn-primary');
        }, 3000);
    <?php endif; ?>
    
    // Validación antes de enviar el formulario
    $('#formEditarCarrera').on('submit', function(e) {
        const nombreCarrera = $('#nombreCarrera').val().trim();
        
        if(nombreCarrera.length < 3) {
            Swal.fire({
                icon: 'error',
                title: 'Nombre muy corto',
                text: 'El nombre de la carrera debe tener al menos 3 caracteres',
                confirmButtonColor: '#3c8dbc'
            });
            return false;
        }
        
        // Cambiar texto del botón durante el envío
        $('#btnGuardar').html('<i class="fa fa-spinner fa-spin" style="margin-right: 8px;"></i> Guardando...');
    });
});
</script>

<style>
    /* Estilos para los inputs */
    .form-control {
        border-radius: 4px;
        height: 42px;
        box-shadow: inset 0 1px 2px rgba(0,0,0,0.1);
        border: 1px solid #ddd;
        transition: all 0.3s;
    }
    
    .form-control:focus {
        border-color: #3c8dbc;
        box-shadow: 0 0 0 3px rgba(60, 141, 188, 0.2);
    }
    
    /* Estilos para los botones */
    .btn {
        transition: all 0.3s;
        position: relative;
        overflow: hidden;
    }
    
    .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .btn::after {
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
    
    .btn:hover::after {
        left: 100%;
    }
    
    /* Estilo para el contenedor del formulario */
    .box-body {
        background-color: #fff;
    }
</style>