<?php

require_once "ConexionBD.php";

class UsuariosM extends ConexionBD
{
    // Iniciar Sesión: retorna un solo usuario asociativo o false si no existe
    static public function IniciarSesionM($tablaBD, $datosC)
    {
        $pdo = ConexionBD::cBD()->prepare("SELECT * FROM $tablaBD WHERE libreta = :libreta");
        $pdo->bindParam(":libreta", $datosC["libreta"], PDO::PARAM_STR);
        $pdo->execute();
        $resultado = $pdo->fetch(PDO::FETCH_ASSOC);
        $pdo = null;
        return $resultado;
    }

    // Ver datos de un usuario por ID, retorna un solo registro asociativo o false
    static public function VerMisDatosM($tablaBD, $id)
    {
        $pdo = ConexionBD::cBD()->prepare("SELECT * FROM $tablaBD WHERE id = :id");
        $pdo->bindParam(":id", $id, PDO::PARAM_INT);
        $pdo->execute();
        $resultado = $pdo->fetch(PDO::FETCH_ASSOC);
        $pdo = null;
        return $resultado;
    }

    // Actualizar datos de usuario
    static public function GuardarDatosM($tablaBD, $datosC)
    {
        $pdo = ConexionBD::cBD()->prepare("UPDATE $tablaBD SET fechanac = :fechanac, direccion = :direccion, telefono = :telefono, correo = :correo, preparatoria = :preparatoria, pais = :pais, clave = :clave WHERE id = :id");

        $pdo->bindParam(":id", $datosC["id"], PDO::PARAM_INT);
        $pdo->bindParam(":fechanac", $datosC["fechanac"], PDO::PARAM_STR);
        $pdo->bindParam(":direccion", $datosC["direccion"], PDO::PARAM_STR);
        $pdo->bindParam(":telefono", $datosC["telefono"], PDO::PARAM_STR);
        $pdo->bindParam(":correo", $datosC["correo"], PDO::PARAM_STR);
        $pdo->bindParam(":preparatoria", $datosC["preparatoria"], PDO::PARAM_STR);
        $pdo->bindParam(":pais", $datosC["pais"], PDO::PARAM_STR);
        $pdo->bindParam(":clave", $datosC["clave"], PDO::PARAM_STR);

        $resultado = $pdo->execute();
        $pdo = null;
        return $resultado;
    }

    // Crear nuevo usuario
    static public function CrearUsuarioM($tablaBD, $datosC)
    {
        $pdo = ConexionBD::cBD()->prepare("INSERT INTO $tablaBD (libreta, clave, apellido, nombre, id_carrera, rol) VALUES (:libreta, :clave, :apellido, :nombre, :id_carrera, :rol)");

        $pdo->bindParam(":libreta", $datosC["libreta"], PDO::PARAM_STR);
        $pdo->bindParam(":clave", $datosC["clave"], PDO::PARAM_STR);
        $pdo->bindParam(":apellido", $datosC["apellido"], PDO::PARAM_STR);
        $pdo->bindParam(":nombre", $datosC["nombre"], PDO::PARAM_STR);
        $pdo->bindParam(":id_carrera", $datosC["id_carrera"], PDO::PARAM_INT);
        $pdo->bindParam(":rol", $datosC["rol"], PDO::PARAM_STR);

        $resultado = $pdo->execute();
        $pdo = null;
        return $resultado;
    }

    // Ver usuarios, si $columna y $valor son null, retorna todos
    static public function VerUsuariosM($tablaBD, $columna = null, $valor = null)
    {
        if ($columna !== null && $valor !== null) {
            $pdo = ConexionBD::cBD()->prepare("SELECT * FROM $tablaBD WHERE $columna = :valor");
            $pdo->bindParam(":valor", $valor, PDO::PARAM_STR);
            $pdo->execute();
            // Retorna un solo registro
            $resultado = $pdo->fetch(PDO::FETCH_ASSOC);
        } else {
            $pdo = ConexionBD::cBD()->prepare("SELECT * FROM $tablaBD");
            $pdo->execute();
            // Retorna todos los registros
            $resultado = $pdo->fetchAll(PDO::FETCH_ASSOC);
        }

        $pdo = null;
        return $resultado;
    }

    // Actualizar usuario
    static public function ActualizarUsuariosM($tablaBD, $datosC)
    {
        $pdo = ConexionBD::cBD()->prepare("UPDATE $tablaBD SET apellido = :apellido, nombre = :nombre, libreta = :libreta, clave = :clave, id_carrera = :id_carrera, rol = :rol WHERE id = :id");

        $pdo->bindParam(":id", $datosC["id"], PDO::PARAM_INT);
        $pdo->bindParam(":apellido", $datosC["apellido"], PDO::PARAM_STR);
        $pdo->bindParam(":nombre", $datosC["nombre"], PDO::PARAM_STR);
        $pdo->bindParam(":libreta", $datosC["libreta"], PDO::PARAM_STR);
        $pdo->bindParam(":clave", $datosC["clave"], PDO::PARAM_STR);
        $pdo->bindParam(":id_carrera", $datosC["id_carrera"], PDO::PARAM_INT);
        $pdo->bindParam(":rol", $datosC["rol"], PDO::PARAM_STR);

        $resultado = $pdo->execute();
        $pdo = null;
        return $resultado;
    }

    // Eliminar usuario
    static public function EliminarUsuariosM($tablaBD, $id)
    {
        $pdo = ConexionBD::cBD()->prepare("DELETE FROM $tablaBD WHERE id = :id");
        $pdo->bindParam(":id", $id, PDO::PARAM_INT);
        $resultado = $pdo->execute();
        $pdo = null;
        return $resultado;
    }

    // Contar usuarios por carrera
    static public function ContarUsuariosPorCarrera($tablaBD, $id_carrera)
    {
        $pdo = ConexionBD::cBD()->prepare("SELECT COUNT(*) FROM $tablaBD WHERE id_carrera = :id_carrera");
        $pdo->bindParam(":id_carrera", $id_carrera, PDO::PARAM_INT);
        $pdo->execute();
        $count = $pdo->fetchColumn();
        $pdo = null;
        return $count;
    }
}

