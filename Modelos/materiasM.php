<?php

require_once "ConexionBD.php";

class MateriasM extends ConexionBD
{
    static public function CrearMateriaM($tablaBD, $datosC)
    {
        $pdo = ConexionBD::cBD()->prepare("INSERT INTO $tablaBD (id_carrera, codigo, nombre, grado, tipo, programa) VALUES (:id_carrera, :codigo, :nombre, :grado, :tipo, :programa)");

        $pdo->bindParam(":id_carrera", $datosC["id_carrera"], PDO::PARAM_INT);
        $pdo->bindParam(":codigo", $datosC["codigo"], PDO::PARAM_STR);
        $pdo->bindParam(":nombre", $datosC["nombre"], PDO::PARAM_STR);
        $pdo->bindParam(":grado", $datosC["grado"], PDO::PARAM_STR);
        $pdo->bindParam(":tipo", $datosC["tipo"], PDO::PARAM_STR);
        $pdo->bindParam(":programa", $datosC["programa"], PDO::PARAM_STR);

        $resultado = $pdo->execute();
        $pdo = null;
        return $resultado;
    }

    static public function VerMateriasM($tablaBD)
    {
        $pdo = ConexionBD::cBD()->prepare("SELECT * FROM $tablaBD ORDER BY grado, codigo ASC");
        $pdo->execute();
        $resultado = $pdo->fetchAll();
        $pdo = null;
        return $resultado;
    }

    // Método para obtener materias por carrera
    static public function VerMateriasPorCarreraM($tablaBD, $id_carrera)
    {
        $pdo = ConexionBD::cBD()->prepare("SELECT * FROM $tablaBD WHERE id_carrera = :id_carrera ORDER BY grado, codigo ASC");
        $pdo->bindParam(":id_carrera", $id_carrera, PDO::PARAM_INT);
        $pdo->execute();
        $resultado = $pdo->fetchAll();
        $pdo = null;
        return $resultado;
    }

    static public function VerMaterias2M($tablaBD, $columna, $valor)
    {
        $pdo = ConexionBD::cBD()->prepare("SELECT * FROM $tablaBD WHERE $columna = :$columna");
        $pdo->bindParam(":" . $columna, $valor, PDO::PARAM_INT);
        $pdo->execute();
        $resultado = $pdo->fetch();
        $pdo = null;
        return $resultado;
    }

    static public function EliminarMateriaM($tablaBD, $id)
    {
        $pdo = ConexionBD::cBD()->prepare("DELETE FROM $tablaBD WHERE id = :id");
        $pdo->bindParam(":id", $id, PDO::PARAM_INT);
        $resultado = $pdo->execute();
        $pdo = null;
        return $resultado;
    }

    static public function CrearComisionM($tablaBD, $datosC)
    {
        $pdo = ConexionBD::cBD()->prepare("INSERT INTO $tablaBD (id_materia, c_maxima, numero, dias, horario) VALUES (:id_materia, :c_maxima, :numero, :dias, :horario)");

        $pdo->bindParam(":id_materia", $datosC["id_materia"], PDO::PARAM_INT);
        $pdo->bindParam(":c_maxima", $datosC["c_maxima"], PDO::PARAM_INT);
        $pdo->bindParam(":numero", $datosC["numero"], PDO::PARAM_INT);
        $pdo->bindParam(":dias", $datosC["dias"], PDO::PARAM_STR);
        $pdo->bindParam(":horario", $datosC["horario"], PDO::PARAM_STR);

        $resultado = $pdo->execute();
        $pdo = null;
        return $resultado;
    }

    static public function VerComisionesM($tablaBD, $columna, $valor)
    {
        $pdo = ConexionBD::cBD()->prepare("SELECT * FROM $tablaBD WHERE $columna = :$columna ORDER BY numero ASC");
        $pdo->bindParam(":" . $columna, $valor, PDO::PARAM_INT);
        $pdo->execute();
        $resultado = $pdo->fetchAll();
        $pdo = null;
        return $resultado;
    }

    static public function VerComisiones2M($tablaBD, $columna, $valor)
    {
        $pdo = ConexionBD::cBD()->prepare("SELECT * FROM $tablaBD WHERE $columna = :$columna");
        $pdo->bindParam(":" . $columna, $valor, PDO::PARAM_INT);
        $pdo->execute();
        $resultado = $pdo->fetch();
        $pdo = null;
        return $resultado;
    }

    static public function BorrarComisionM($tablaBD, $id)
    {
        $pdo = ConexionBD::cBD()->prepare("DELETE FROM $tablaBD WHERE id = :id");
        $pdo->bindParam(":id", $id, PDO::PARAM_INT);
        $resultado = $pdo->execute();
        $pdo = null;
        return $resultado;
    }

    static public function ColocarNotaM($tablaBD, $datosC)
    {
        $pdo = ConexionBD::cBD()->prepare("INSERT INTO $tablaBD (id_alumno, libreta, id_materia, fecha, profesor, nota_final, estado) VALUES (:id_alumno, :libreta, :id_materia, :fecha, :profesor, :nota_final, :estado)");

        $pdo->bindParam(":id_alumno", $datosC["id_alumno"], PDO::PARAM_INT);
        $pdo->bindParam(":id_materia", $datosC["id_materia"], PDO::PARAM_INT);
        $pdo->bindParam(":libreta", $datosC["libreta"], PDO::PARAM_STR);
        $pdo->bindParam(":fecha", $datosC["fecha"], PDO::PARAM_STR);
        $pdo->bindParam(":profesor", $datosC["profesor"], PDO::PARAM_STR);
        $pdo->bindParam(":nota_final", $datosC["nota_final"], PDO::PARAM_STR);
        $pdo->bindParam(":estado", $datosC["estado"], PDO::PARAM_STR);

        if ($pdo->execute()) {
            $pdo = null;
            return true;
        }

        $pdo = null;
        return false;
    }

    static public function VerNotasM($tablaBD, $columna, $valor)
    {
        $pdo = ConexionBD::cBD()->prepare("SELECT * FROM $tablaBD WHERE $columna = :valor");
        $pdo->bindParam(":valor", $valor, PDO::PARAM_INT);
        $pdo->execute();
        $resultado = $pdo->fetchAll();
        $pdo = null;
        return $resultado;
    }

    static public function VerNotas2M($tablaBD, $columna, $valor)
    {
        $pdo = ConexionBD::cBD()->prepare("SELECT * FROM $tablaBD WHERE $columna = :valor");
        $pdo->bindParam(":valor", $valor, PDO::PARAM_INT);
        $pdo->execute();
        $resultado = $pdo->fetch();
        $pdo = null;
        return $resultado;
    }

    // Método para ver nota por alumno y materia
    static public function VerNotaPorAlumnoMateriaM($tablaBD, $id_alumno, $id_materia)
    {
        $pdo = ConexionBD::cBD()->prepare("SELECT * FROM $tablaBD WHERE id_alumno = :id_alumno AND id_materia = :id_materia");
        $pdo->bindParam(":id_alumno", $id_alumno, PDO::PARAM_INT);
        $pdo->bindParam(":id_materia", $id_materia, PDO::PARAM_INT);
        $pdo->execute();
        $resultado = $pdo->fetch();
        $pdo = null;
        return $resultado;
    }

    static public function CambiarNotaM($tablaBD, $datosC)
    {
        $pdo = ConexionBD::cBD()->prepare("UPDATE $tablaBD SET fecha = :fecha, profesor = :profesor, estado = :estado, nota_final = :nota_final WHERE id = :id");

        $pdo->bindParam(":id", $datosC["id"], PDO::PARAM_INT);
        $pdo->bindParam(":profesor", $datosC["profesor"], PDO::PARAM_STR);
        $pdo->bindParam(":fecha", $datosC["fecha"], PDO::PARAM_STR);
        $pdo->bindParam(":estado", $datosC["estado"], PDO::PARAM_STR);
        $pdo->bindParam(":nota_final", $datosC["nota_final"], PDO::PARAM_STR);

        if ($pdo->execute()) {
            $pdo = null;
            return true;
        }

        $pdo = null;
        return false;
    }

    static public function InscribirMateriaM($tablaBD, $datosC)
    {
        // Verificación: evitar duplicados
        $verificar = self::VerificarInscripcionExistente($tablaBD, $datosC["id_alumno"], $datosC["id_materia"]);

        if ($verificar) {
            return "existe"; // Ya está inscrito
        }

        $pdo = ConexionBD::cBD()->prepare("INSERT INTO $tablaBD (id_alumno, id_materia, id_comision) VALUES (:id_alumno, :id_materia, :id_comision)");

        $pdo->bindParam(":id_alumno", $datosC["id_alumno"], PDO::PARAM_INT);
        $pdo->bindParam(":id_materia", $datosC["id_materia"], PDO::PARAM_INT);
        $pdo->bindParam(":id_comision", $datosC["id_comision"], PDO::PARAM_INT);

        $resultado = $pdo->execute();
        $pdo = null;

        return $resultado;
    }

    static public function VerInscMateriasM($tablaBD, $columna, $valor)
    {
        $pdo = ConexionBD::cBD()->prepare("SELECT * FROM $tablaBD WHERE $columna = :valor");
        $pdo->bindParam(":valor", $valor, PDO::PARAM_STR);
        $pdo->execute();
        $resultado = $pdo->fetchAll();
        $pdo = null;
        return $resultado;
    }

    static public function VerInscMaterias2M($tablaBD, $columna, $valor)
    {
        $pdo = ConexionBD::cBD()->prepare("SELECT * FROM $tablaBD WHERE $columna = :valor");
        $pdo->bindParam(":valor", $valor, PDO::PARAM_STR);
        $pdo->execute();
        $resultado = $pdo->fetch();
        $pdo = null;
        return $resultado;
    }

    static public function BorrarInscMM($tablaBD, $id)
    {
        $pdo = ConexionBD::cBD()->prepare("DELETE FROM $tablaBD WHERE id = :id");
        $pdo->bindParam(":id", $id, PDO::PARAM_INT);
        $resultado = $pdo->execute();
        $pdo = null;
        return $resultado;
    }

    static public function VaciarRegistrosMateriasM($tablaBD)
    {
        $pdo = ConexionBD::cBD()->prepare("DELETE FROM $tablaBD");
        $resultado = $pdo->execute();
        $pdo = null;
        return $resultado;
    }

    // Nuevo: Verificar si existe inscripción
    static public function VerificarInscripcionExistente($tablaBD, $id_alumno, $id_materia)
    {
        $pdo = ConexionBD::cBD()->prepare("SELECT * FROM $tablaBD WHERE id_alumno = :id_alumno AND id_materia = :id_materia");
        $pdo->bindParam(":id_alumno", $id_alumno, PDO::PARAM_INT);
        $pdo->bindParam(":id_materia", $id_materia, PDO::PARAM_INT);
        $pdo->execute();

        $resultado = $pdo->fetch();
        $pdo = null;
        return $resultado;
    }

    // Nuevo método para obtener materias de una carrera que tienen al menos una comisión creada, sin repetir
    static public function VerMateriasConComisionesM($tablaMaterias, $tablaComisiones, $id_carrera)
    {
        $pdo = ConexionBD::cBD()->prepare("
            SELECT DISTINCT m.*
            FROM $tablaMaterias m
            INNER JOIN $tablaComisiones c ON m.id = c.id_materia
            WHERE m.id_carrera = :id_carrera
            ORDER BY m.grado, m.codigo ASC
        ");

        $pdo->bindParam(":id_carrera", $id_carrera, PDO::PARAM_INT);
        $pdo->execute();
        $resultado = $pdo->fetchAll();
        $pdo = null;
        return $resultado;
    }
}
