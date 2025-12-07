<?php
class AjustesC{

  static public function VerAjustesC($columna, $valor){
    $tablaBD = "ajustes";
    $resultado = AjustesM::VerAjustesM($tablaBD, $columna, $valor);
    return $resultado;
  }

  public function CambiarCuatrimestreC(){
    if(isset($_POST["cuatrimestreA"])){
      $tablaBD = "ajustes";
      $cuatrimestre = $_POST["cuatrimestreA"];
      $resultado = AjustesM::CambiarCuatrimestreM($tablaBD, $cuatrimestre);
      if($resultado == true){
        echo '<script>window.location = "Editar-Inicio";</script>';
      }
    }
  }

  public function ActualizarAjustesC(){
    if(isset($_POST["1_fecha_inicio"])){
      $tablaBD = "ajustes";
      $datosC = array(
        "1_fecha_inicio"=>$_POST["1_fecha_inicio"],
        "1_fecha_fin"=>$_POST["1_fecha_fin"],
        "2_fecha_inicio"=>$_POST["2_fecha_inicio"],
        "2_fecha_fin"=>$_POST["2_fecha_fin"],
        "examenes_i"=>$_POST["examenes_i"],
        "examenes_f"=>$_POST["examenes_f"],
        "materias_i"=>$_POST["materias_i"],
        "materias_f"=>$_POST["materias_f"]
      );
      $resultado = AjustesM::ActualizarAjustesM($tablaBD, $datosC);
      if($resultado == true){
        echo '<script>window.location = "Editar-Inicio";</script>';
      }
    }
  }
  public function HMC() {

        if (!empty($_POST["h_materias"])) {

            $tablaBD = "ajustes";

            $datosC = array(
                "id" => 1,
                "h_materias" => trim($_POST["h_materias"])
            );

            $ajustes = new AjustesM();
            $resultado = $ajustes->HMM($datosC, $tablaBD);

            if ($resultado) {
                echo '<script>
                    window.location = "Carreras";
                </script>';
            } else {
                echo '<script>
                    alert("Ocurrió un error al actualizar los ajustes.");
                </script>';
            }
        }
    }






}
?>
