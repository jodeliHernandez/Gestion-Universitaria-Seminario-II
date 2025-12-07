<header class="main-header">
  <!-- Logo -->
  <a href="http://localhost/universidad/inicio/index2.html" class="logo" style="background-color: #fff; border-bottom: 1px solid rgba(0,0,0,0.1);">
    <!-- Logo mini -->
    <span class="logo-mini" style="padding: 10px 0;">
      <b class="fa fa-university" style="font-size: 25px; color: #3c8dbc; text-shadow: 0 1px 2px rgba(0,0,0,0.1);"></b>
    </span>
    <!-- Logo grande -->
    <span class="logo-lg" style="padding: 10px 15px;">
      <img src="http://localhost/universidad/Vistas/img/logo.png" class="img-responsive" alt="" style="max-height: 45px; width: auto; display: inline-block; vertical-align: middle;">
      <span style="display: inline-block; vertical-align: middle; margin-left: 10px; color: #333; font-weight: 600; font-size: 18px;">UNIVERSIDAD</span>
    </span>
  </a>

  <!-- Barra de navegación -->
  <nav class="navbar navbar-static-top" style="background: linear-gradient(135deg, #3c8dbc 0%, #367fa9 100%); box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-bottom: none;">
    <!-- Botón sidebar -->
    <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button" style="color: #fff; text-shadow: 0 1px 1px rgba(0,0,0,0.2);">
      <span class="sr-only">Toggle navigation</span>
      <span class="icon-bar" style="background-color: rgba(255,255,255,0.8);"></span>
      <span class="icon-bar" style="background-color: rgba(255,255,255,0.8);"></span>
      <span class="icon-bar" style="background-color: rgba(255,255,255,0.8);"></span>
    </a>

    <!-- Menú usuario -->
    <div class="navbar-custom-menu">
      <ul class="nav navbar-nav">
        <li class="dropdown user user-menu">
          <a href="#" class="dropdown-toggle" data-toggle="dropdown" style="padding: 15px; color: #fff; text-shadow: 0 1px 1px rgba(0,0,0,0.2);">
            <i class="fa fa-user-circle" style="font-size: 20px; margin-right: 5px;"></i>
            <?php
              echo '<span class="hidden-xs" style="font-weight: 500;">' . htmlspecialchars($_SESSION["apellido"]) . " " . htmlspecialchars($_SESSION["nombre"]) . '</span>';
            ?>
            <i class="fa fa-caret-down" style="margin-left: 5px;"></i>
          </a>
          <ul class="dropdown-menu" style="border-radius: 4px; border: 1px solid rgba(0,0,0,0.1); box-shadow: 0 5px 15px rgba(0,0,0,0.2); width: 280px;">
            <!-- Cabecera usuario -->
            <li class="user-header" style="height: auto; padding: 20px; text-align: center; background: linear-gradient(135deg, #3c8dbc 0%, #367fa9 100%); color: #fff;">
              <i class="fa fa-user-circle" style="font-size: 60px; margin-bottom: 10px; color: rgba(255,255,255,0.9);"></i>
              <?php
                if ($_SESSION["rol"] == "Administrador") {
                    echo '<p style="margin: 5px 0; font-size: 16px; font-weight: 500;">' . htmlspecialchars($_SESSION["apellido"]) . " " . htmlspecialchars($_SESSION["nombre"]) . '</p>';
                    echo '<small style="display: block; font-size: 13px; opacity: 0.9;">Administrador</small>';
                } else {
                    echo '<p style="margin: 5px 0; font-size: 16px; font-weight: 500;">' . htmlspecialchars($_SESSION["apellido"]) . " " . htmlspecialchars($_SESSION["nombre"]) . '</p>';
                    echo '<small style="display: block; font-size: 13px; opacity: 0.9;">Libreta: ' . htmlspecialchars($_SESSION["libreta"]) . '</small>';

                    $columna = "id";
                    $valor = $_SESSION["id_carrera"] ?? null;

                    if ($valor) {
                        $carrera = CarrerasC::VerCarreras2C($columna, $valor);
                        if ($carrera && isset($carrera["nombre"])) {
                            echo '<small style="display: block; font-size: 13px; opacity: 0.9; margin-top: 5px;">' . htmlspecialchars($carrera["nombre"]) . '</small>';
                        } else {
                            echo '<small style="display: block; font-size: 13px; opacity: 0.9; margin-top: 5px;">Carrera no asignada</small>';
                        }
                    } else {
                        echo '<small style="display: block; font-size: 13px; opacity: 0.9; margin-top: 5px;">Carrera no asignada</small>';
                    }
                }
              ?>
            </li>
            
            <!-- Pie de usuario -->
            <li class="user-footer" style="padding: 15px; background-color: #f9f9f9;">
              <div class="pull-left">
                <a href="http://localhost/universidad/mis-datos" class="btn btn-primary btn-flat" style="border-radius: 3px; font-weight: 500; padding: 6px 12px; background-color: #3c8dbc; border-color: #367fa9;">
                  <i class="fa fa-user" style="margin-right: 5px;"></i> Mis Datos
                </a>
              </div>
              <div class="pull-right">
                <a href="http://localhost/universidad/salir" class="btn btn-default btn-flat" style="border-radius: 3px; font-weight: 500; padding: 6px 12px; background-color: #f4f4f4; color: #444;">
                  <i class="fa fa-sign-out" style="margin-right: 5px;"></i> Salir
                </a>
              </div>
            </li>
          </ul>
        </li>
      </ul>
    </div>
  </nav>
</header>

<style>
  /* Animaciones */
  .user-menu .dropdown-toggle {
    transition: all 0.3s ease;
  }
  
  .user-menu .dropdown-toggle:hover {
    background-color: rgba(255,255,255,0.1) !important;
  }
  
  .dropdown-menu {
    animation: fadeIn 0.3s ease-out;
  }
  
  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
  }
  
  /* Mejoras para el logo */
  .logo {
    transition: all 0.3s ease;
  }
  
  .logo:hover {
    opacity: 0.9;
  }
  
  /* Efecto hover para botones */
  .btn-primary:hover {
    background-color: #367fa9 !important;
    border-color: #2c6a8f !important;
  }
  
  .btn-default:hover {
    background-color: #e7e7e7 !important;
  }
</style>