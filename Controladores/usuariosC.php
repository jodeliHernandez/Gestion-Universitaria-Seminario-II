<?php
class UsuariosC {
    
    // Iniciar sesión
    public function IniciarSesionC() {
        if (isset($_POST["libreta"])) {
            if (preg_match('/^[a-zA-Z0-9]+$/', $_POST["libreta"]) && preg_match('/^[a-zA-Z0-9.]+$/', $_POST["clave"])) {
                $tablaBD = "usuarios";
                $datosC = [
                    "libreta" => $_POST["libreta"],
                    "clave" => $_POST["clave"]
                ];

                $resultado = UsuariosM::IniciarSesionM($tablaBD, $datosC);

                if ($resultado && $resultado["libreta"] == $_POST["libreta"] && $resultado["clave"] == $_POST["clave"]) {
                    session_start();
                    $_SESSION["Ingresar"] = true;
                    $_SESSION["rol"] = $resultado["rol"] ?? 'Usuario';
                    $_SESSION["libreta"] = $resultado["libreta"];
                    $_SESSION["clave"] = $resultado["clave"];
                    $_SESSION["nombre"] = $resultado["nombre"];
                    $_SESSION["apellido"] = $resultado["apellido"];
                    $_SESSION["id_carrera"] = $resultado["id_carrera"];
                    $_SESSION["id"] = $resultado["id"];

                    echo '<script>window.location = "inicio";</script>';
                } else {
                    echo '<br><div class="alert alert-danger">Error al Ingresar</div>';
                }
            }
        }
    }

    // Mostrar formulario con los datos del usuario para editar
   public function VerMisDatosC() {
    $tablaBD = "usuarios";
    $id = $_SESSION["id"];
    $resultado = UsuariosM::VerMisDatosM($tablaBD, $id);

    echo '<form method="post">
            <div class="row">
                <div class="col-md-6 col-xs-12">
                    <h2>Fecha de Nacimiento:</h2>
                    <input type="date" class="input-lg" name="fechanac" value="'.$resultado["fechanac"].'">

                    <input type="hidden" name="Uid" value="'.$_SESSION["id"].'">

                    <h2>Dirección:</h2>
                    <input type="text" class="input-lg" name="direccion" value="'.$resultado["direccion"].'">

                    <h2>Teléfono:</h2>
                    <input type="text" class="input-lg" name="telefono" value="'.$resultado["telefono"].'">

                    <h2>Contraseña:</h2>
                    <input type="text" class="input-lg" name="clave" value="'.$resultado["clave"].'">
                </div>

                <div class="col-md-6 col-xs-12">
                    <h2>Correo Electrónico:</h2>
                    <input type="email" class="input-lg" name="correo" value="'.$resultado["correo"].'">

                    <h2>Bachillerato:</h2>
                    <input type="text" class="input-lg" name="preparatoria" value="'.$resultado["preparatoria"].'">

                    <h2>País:</h2>
                    <input type="text" class="input-lg" name="pais" value="'.$resultado["pais"].'">

                    <br><br>
                    <button type="submit" class="btn btn-success">Guardar</button>
                </div>
            </div>
        </form>';
}


    // Guardar los datos actualizados del usuario
    public function GuardarDatosC() {
        if(isset($_POST["Uid"])) {
            $tablaBD = "usuarios";
            $datosC = [
                "id" => $_POST["Uid"],
                "fechanac" => $_POST["fechanac"],
                "direccion" => $_POST["direccion"],
                "telefono" => $_POST["telefono"],
                "correo" => $_POST["correo"],
                "preparatoria" => $_POST["preparatoria"],
                "pais" => $_POST["pais"],
                "clave" => $_POST["clave"]
            ];

            $resultado = UsuariosM::GuardarDatosM($tablaBD, $datosC);

            if($resultado == true) {
                echo '<script>window.location = "http://localhost/universidad/mis-datos";</script>';
            }
        }
    }

    // Crear nuevo usuario
    public function CrearUsuarioC(){
        if(isset($_POST["apellidoU"])){
            $tablaBD = "usuarios";
            $datosC = [
                "apellido" => $_POST["apellidoU"],
                "nombre" => $_POST["nombreU"],
                "libreta" => $_POST["usuarioU"],
                "clave" => $_POST["claveU"],
                "id_carrera" => $_POST["carreraU"],
                "rol" => $_POST["rolU"]
            ];

            $resultado = UsuariosM::CrearUsuarioM($tablaBD, $datosC);

            if($resultado == true){
                echo '<script>window.location = "usuarios";</script>';
            }
        }
    }

    // Ver usuarios (puede buscar por columna y valor)
    static public function VerUsuariosC($columna, $valor){
        $tablaBD = "usuarios";
        $resultado = UsuariosM::VerUsuariosM($tablaBD, $columna, $valor);
        return $resultado;
    }

    // Actualizar usuario
    public function ActualizarUsuariosC(){
        if(isset($_POST["Uid"])){
            $tablaBD = "usuarios";
            $datosC = [
                "id" => $_POST["Uid"],
                "apellido" => $_POST["apellidoEU"],
                "nombre" => $_POST["nombreEU"],
                "libreta" => $_POST["usuarioEU"],
                "clave" => $_POST["claveEU"],
                "id_carrera" => $_POST["carreraEU"],
                "rol" => $_POST["rolEU"]
            ];

            $resultado = UsuariosM::ActualizarUsuariosM($tablaBD, $datosC);

            if($resultado == true){
                echo '<script>window.location = "usuarios";</script>';
            }
        }
    }

    // Eliminar usuario
    public function EliminarUsuariosC(){
        if(isset($_GET["Uid"])){
            $tablaBD = "usuarios";
            $id = $_GET["Uid"];
            $resultado = UsuariosM::EliminarUsuariosM($tablaBD, $id);

            if($resultado == true){
                echo '<script>window.location = "usuarios";</script>';
            }
        }
    }
}
