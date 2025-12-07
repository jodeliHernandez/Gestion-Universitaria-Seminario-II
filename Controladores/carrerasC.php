<?php

class CarrerasC {

    // Crear Carrera
    public function CrearCarreraC(){
        if(isset($_POST["carrera"])){
            $tablaBD = "carreras";
            $carrera = $_POST["carrera"];
            $resultado = CarrerasM::CrearCarreraM($tablaBD, $carrera);

            if($resultado == true){
                echo '<script>
                    window.location = "Carreras";
                </script>';
            }
        }
    }

    // Ver Carreras
    public static function VerCarrerasC(){
        $tablaBD = "carreras";
        $resultado = CarrerasM::VerCarrerasM($tablaBD);
        return $resultado;
    }
 public static function VerCarreras2C($columna, $valor) {
    $tablaBD = "carreras";
    $resultado = CarrerasM::VerCarreras2M($tablaBD, $columna, $valor);
    return $resultado;
}

    // Obtener una carrera específica (modificado para manejar mejor los errores)
    public static function CarreraC($columna, $valor){
        $tablaBD = "carreras";
        $resultado = CarrerasM::EditarCarreraM($tablaBD, $valor);
        
        // Validar que el resultado no sea false y sea un array
        if($resultado === false || !is_array($resultado)){
            return false;
        }
        
        return $resultado;
    }

    // Editar Carrera
    public function EditarCarreraC(){
        $tablaBD = "carreras";

        $exp = explode("/", $_GET["url"]);
        $id = $exp[1];

        $resultado = CarrerasM::EditarCarreraM($tablaBD, $id);

        // Validar el resultado antes de usarlo
        if($resultado === false || !isset($resultado["nombre"])){
            echo '<div class="alert alert-danger">No se encontró la carrera</div>';
            return;
        }

        echo '<div class="col-md-6 col-xs-12">
                <h2>Nombre de la Carrera:</h2>
                <input type="text" name="carrera" class="form-control input-lg" value="'.htmlspecialchars($resultado["nombre"]).'" required>
                <input type="hidden" name="Cid" value="'.htmlspecialchars($resultado["id"]).'">
                <br>
                <button class="btn btn-success" type="submit">Guardar Cambios</button>
              </div>';
    }

    // Actualizar Carreras
    public function ActualizarCarrerasC(){
        if(isset($_POST["carrera"])){
            $tablaBD = "carreras";
            $datosC = array("id" => $_POST["Cid"], "carrera" => $_POST["carrera"]);

            $resultado = CarrerasM::ActualizarCarrerasM($tablaBD, $datosC);

            if($resultado == true){
                echo '<script>
                    window.location = "http://localhost/universidad/Carreras";
                </script>';
            }
        }
    }

   public function BorrarCarrerasC()
{
    if (!isset($_GET["url"])) {
        // No hay URL, no hacer nada
        return;
    }

    $exp = explode("/", $_GET["url"]);

    if (!isset($exp[1]) || !is_numeric($exp[1])) {
        // No hay un ID válido, simplemente retornar sin hacer nada
        return;
    }

    $id = (int)$exp[1];

    // Verificar si hay usuarios asociados a esta carrera
    $usuariosAsociados = UsuariosM::ContarUsuariosPorCarrera("usuarios", $id);

    if ($usuariosAsociados > 0) {
        echo '<script>
            alert("No puedes borrar esta carrera porque tiene estudiantes asociados.");
            window.location = "http://localhost/universidad/Carreras";
        </script>';
        return;
    }

    $tablaBD = "carreras";
    $resultado = CarrerasM::BorrarCarrerasM($tablaBD, $id);

    if ($resultado == true) {
        echo '<script>
            window.location = "http://localhost/universidad/Carreras";
        </script>';
    } else {
        echo '<script>
            alert("Error al borrar la carrera.");
            window.location = "http://localhost/universidad/Carreras";
        </script>';
    }
}


    


}