<?php

require_once "ConexionBD.php";

class CarrerasM extends ConexionBD{

	//Crear Carrera
static public function CrearCarreraM($tablaBD, $carrera){
    try {
        $pdo = ConexionBD::cBD()->prepare("INSERT INTO $tablaBD (nombre) VALUES (:nombre)");

        $pdo->bindParam(":nombre", $carrera, PDO::PARAM_STR);

        if($pdo->execute()){
            $pdo = null;
            return true;
        } else {
            $pdo = null;
            return false;
        }
    } catch (PDOException $e) {
        // Puedes loguear el error o manejarlo aquí
        return false;
    }
}




	//Ver Carreras
	static public function VerCarrerasM($tablaBD){

		$pdo = ConexionBD::cBD()->prepare("SELECT * FROM $tablaBD");

		$pdo -> execute();

		return $pdo -> fetchAll();

		$pdo -> close();
		$pdo = null;  

	}
    	//Ver Carreras
	static public function VerCarreras2M($tablaBD,$columna, $valor){

		$pdo = ConexionBD::cBD()->prepare("SELECT * FROM $tablaBD where $columna =:$columna");

        $pdo -> bindParam(":".$columna, $valor, PDO::PARAM_INT);

		$pdo -> execute();

		return $pdo -> fetch();

		$pdo -> close();
		$pdo = null;  

	}



	//Editar Carreras
	static public function EditarCarreraM($tablaBD, $id){
    if(!is_numeric($id)) return false;  // Validar que sea numérico

    $pdo = ConexionBD::cBD()->prepare("SELECT * FROM $tablaBD WHERE id = :id");
    $pdo->bindParam(":id", $id, PDO::PARAM_INT);
    $pdo->execute();
    $resultado = $pdo->fetch();
    $pdo = null;
    return $resultado;
}



//Actualizar Carreras
static public function ActualizarCarrerasM($tablaBD, $datosC){
    try {
        $pdo = ConexionBD::cBD()->prepare("UPDATE $tablaBD SET nombre = :nombre WHERE id = :id");

        $pdo->bindParam(":id", $datosC["id"], PDO::PARAM_INT);
        $pdo->bindParam(":nombre", $datosC["carrera"], PDO::PARAM_STR);

        if($pdo->execute()){
            $pdo = null;
            return true;
        } else {
            $pdo = null;
            return false;
        }
    } catch (PDOException $e) {
        // Aquí puedes loguear el error o mostrar un mensaje personalizado
        return false;
    }
}

//Borrar Carreras
static public function BorrarCarrerasM($tablaBD, $id){
    try {
        $pdo = ConexionBD::cBD()->prepare("DELETE FROM $tablaBD WHERE id = :id");

        $pdo->bindParam(":id", $id, PDO::PARAM_INT);

        if($pdo->execute()){
            $pdo = null;
            return true;
        } else {
            $pdo = null;
            return false;
        }
    } catch (PDOException $e) {
        // Log o manejo de error aquí
        return false;
    }
}

static public function ContarUsuariosPorCarrera($tabla, $idCarrera)
{
    $pdo = ConexionBD::cBD()->prepare("SELECT COUNT(*) as total FROM $tabla WHERE id_carrera = :id_carrera");
    $pdo->bindParam(":id_carrera", $idCarrera, PDO::PARAM_INT);
    $pdo->execute();

    $resultado = $pdo->fetch();

    return $resultado["total"];
}



}