<?php
session_start();
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Universidad</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <link rel="stylesheet" href="http://localhost/universidad/Vistas/bower_components/bootstrap/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="http://localhost/universidad/Vistas/bower_components/font-awesome/css/font-awesome.min.css">
  <link rel="stylesheet" href="http://localhost/universidad/Vistas/bower_components/Ionicons/css/ionicons.min.css">
  <link rel="stylesheet" href="http://localhost/universidad/Vistas/dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="http://localhost/universidad/Vistas/dist/css/skins/_all-skins.min.css">

  <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
</head>

<body class="hold-transition skin-black-light sidebar-mini login-page">

  <?php
  if (isset($_SESSION["Ingresar"]) && $_SESSION["Ingresar"] == true) {

    echo '<div class="wrapper">';

    include "modulos/cabecera.php";

    if ($_SESSION["rol"] == "Administrador") {
      include "modulos/menu.php";
    } elseif ($_SESSION["rol"] == "Estudiante") {
      include "modulos/menuEstudiante.php";
    }

    if (isset($_GET["url"])) {
      $url = explode("/", $_GET["url"]);

      // Casos específicos para Estudiantes
      if ($url[0] == "Estudiantes" && isset($url[1]) && $url[1] == "Ver-Plan") {
        include "modulos/Ver-Plan.php";
      } elseif ($url[0] == "Estudiantes") {
        include "modulos/Estudiantes.php";
      }
      // Otros módulos
      elseif (
        $url[0] == "inicio" || $url[0] == "salir" || $url[0] == "mis-datos"
        || $url[0] == "Carreras" || $url[0] == "Editar-Carrera" || $url[0] == "usuarios"
        || $url[0] == "Editar-Inicio" || $url[0] == "Crear-Materias"
        || $url[0] == "Crear-Comisiones" || $url[0] == "Nota-Materia"
        || $url[0] == "Editar-Nota" || $url[0] == "menuEstudiante"|| $url[0] == "Plan-de-Estudios"
        || $url[0] == "Materias"|| $url[0] == "insc-materia"|| $url[0] == "inscripto-M"
      ) {

        include "modulos/" . $url[0] . ".php";
      }
    } else {
      include "modulos/inicio.php";
    }

    echo '</div>';
  } elseif (isset($_GET["url"]) && $_GET["url"] == "Ingresar") {
    include "modulos/Ingresar.php";
  } else {
    include "modulos/Ingresar.php";
  }
  ?>

  <script src="http://localhost/universidad/Vistas/bower_components/jquery/dist/jquery.min.js"></script>
  <script src="http://localhost/universidad/Vistas/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
  <script src="http://localhost/universidad/Vistas/bower_components/jquery-slimscroll/jquery.slimscroll.min.js"></script>
  <script src="http://localhost/universidad/Vistas/bower_components/fastclick/lib/fastclick.js"></script>
  <script src="http://localhost/universidad/Vistas/dist/js/adminlte.min.js"></script>
  <script src="http://localhost/universidad/Vistas/dist/js/demo.js"></script>
  <script src="http://localhost/universidad/Vistas/js/usuarios.js"></script>
  <script src="http://localhost/universidad/Vistas/js/materias.js"></script>
  <script>
    $(document).ready(function() {
      $('.sidebar-menu').tree()
    })
  </script>

</body>

</html>