<div class="content-wrapper">
    <section class="content">
        <div class="row">
            <div class="col-md-8 col-md-offset-2">
                <!-- Enhanced Form Box -->
                <div class="box box-solid box-primary">
                    <div class="box-header with-border" style="background: linear-gradient(to right, #367fa9, #3c8dbc);">
                        <h3 class="box-title" style="color: white; text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">
                            <i class="fa fa-user-circle"></i> Mis Datos Personales
                        </h3>
                        <div class="box-tools pull-right">
                            <button type="button" class="btn btn-box-tool btn-transparent" data-widget="collapse" style="color: white;">
                                <i class="fa fa-chevron-up"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Form Body with subtle pattern -->
                    <div class="box-body" style="background-color: #f9f9f9; border-bottom: 1px solid #d2d6de;">
                        <div class="row">
                            <div class="col-md-12">
                                <?php
                                $datos = new UsuariosC();
                                $datos->VerMisDatosC();
                                ?>
                                
                                <?php
                                $guardar = new UsuariosC();
                                $guardar->GuardarDatosC();
                                ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Enhanced Footer with shadow -->
                    <div class="box-footer clearfix" style="box-shadow: inset 0 1px 0 rgba(255,255,255,.15), 0 1px 5px rgba(0,0,0,.075);">
                        <button type="reset" class="btn btn-default btn-flat">
                            <i class="fa fa-undo"></i> Restablecer
                        </button>
                        <button type="submit" class="btn btn-primary btn-flat pull-right" style="background: linear-gradient(to bottom, #367fa9, #3c8dbc); border: none;">
                            <i class="fa fa-save"></i> Guardar Cambios
                        </button>
                    </div>
                </div>
                
                <!-- Additional Info Box (optional) -->
                <div class="box box-solid box-default">
                    <div class="box-header with-border">
                        <h3 class="box-title"><i class="fa fa-info-circle"></i> Información Importante</h3>
                    </div>
                    <div class="box-body">
                        <p class="text-muted">
                            <small>
                                <i class="fa fa-exclamation-triangle text-yellow"></i> Por favor verifique que todos los datos ingresados sean correctos antes de guardar.
                            </small>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<style>
    .box-primary {
        border-top: 3px solid #3c8dbc;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    
    .btn-transparent {
        background: transparent;
        border: none;
    }
    
    .btn-transparent:hover {
        background: rgba(255,255,255,0.2);
    }
    
    .form-control:focus {
        border-color: #3c8dbc;
        box-shadow: 0 0 0 0.2rem rgba(60, 141, 188, 0.25);
    }
</style>