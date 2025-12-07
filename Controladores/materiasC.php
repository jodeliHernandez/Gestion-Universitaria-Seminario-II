<?php

require_once "Modelos/materiasM.php";

class MateriasC
{
    public function CrearMateriaC()
    {
        if (isset($_POST["Cid"])) {
            $rutaPrograma = "";

            if (isset($_FILES["programa"]) && $_FILES["programa"]["type"] == "application/pdf") {
                $nombre = mt_rand(10, 999);
                $rutaPrograma = "Vistas/programas/Prog-" . $nombre . ".pdf";
                move_uploaded_file($_FILES["programa"]["tmp_name"], $rutaPrograma);
            }

            $tablaBD = "materias";

            $datosC = array(
                "id_carrera" => $_POST["Cid"],
                "codigo" => $_POST["codigo"],
                "nombre" => $_POST["nombre"],
                "grado" => $_POST["grado"],
                "tipo" => $_POST["tipo"],
                "programa" => $rutaPrograma
            );

            $resultado = MateriasM::CrearMateriaM($tablaBD, $datosC);

            if ($resultado) {
                echo '<script>window.location = "http://localhost/universidad/Crear-Materias/' . $_POST["Cid"] . '";</script>';
            }
        }
    }

    static public function VerMateriasC()
    {
        $tablaBD = "materias";
        return MateriasM::VerMateriasM($tablaBD);
    }

    // Método para ver materias por carrera
    static public function VerMateriasPorCarreraC($id_carrera)
    {
        $tablaBD = "materias";
        return MateriasM::VerMateriasPorCarreraM($tablaBD, $id_carrera);
    }

    static public function VerMaterias2C($columna, $valor)
    {
        $tablaBD = "materias";
        return MateriasM::VerMaterias2M($tablaBD, $columna, $valor);
    }

    public function EliminarMateriaC()
    {
        if (isset($_GET["Mid"])) {
            $tablaBD = "materias";
            $resultado = MateriasM::EliminarMateriaM($tablaBD, $_GET["Mid"]);

            if ($resultado) {
                echo '<script>window.location = "http://localhost/universidad/Crear-Materias/' . $_GET["Cid"] . '";</script>';
            }
        }
    }

    public function CrearComisionC()
    {
        if (isset($_POST["id_materia"])) {
            $tablaBD = "comisiones";

            $datosC = array(
                "id_materia" => $_POST["id_materia"],
                "numero" => $_POST["numero"],
                "c_maxima" => $_POST["c_maxima"],
                "dias" => $_POST["dias"],
                "horario" => $_POST["horario"]
            );

            $id_materia = $_POST["id_materia"];

            $resultado = MateriasM::CrearComisionM($tablaBD, $datosC);

            if ($resultado) {
                echo '<script>window.location = "http://localhost/universidad/Crear-Comisiones/' . $id_materia . '";</script>';
            }
        }
    }

    static public function VerComisionesC($columna, $valor)
    {
        $tablaBD = "comisiones";
        return MateriasM::VerComisionesM($tablaBD, $columna, $valor);
    }

    static public function VerComisiones2C($columna, $valor)
    {
        $tablaBD = "comisiones";
        return MateriasM::VerComisiones2M($tablaBD, $columna, $valor);
    }

    public function BorrarComisionC()
    {
        if (isset($_GET["Mid"])) {
            $tablaBD = "comisiones";

            $id = $_GET["Mid"];
            $Mid = $_GET["Cid"]; // Revisa si usas este valor o eliminarlo

            $resultado = MateriasM::BorrarComisionM($tablaBD, $id);

            if ($resultado) {
                echo '<script>window.location = "http://localhost/universidad/Crear-Comisiones/' . $Mid . '";</script>';
            }
        }
    }

    public function ColocarNotaC()
    {
        if (isset($_POST["id_alumno"])) {
            $libreta = $_POST["libreta"];
            $id_carrera = $_POST["id_carrera"];
            $tablaBD = "notas";

            $datosC = array(
                "id_alumno" => $_POST["id_alumno"],
                "libreta" => $_POST["libreta"],
                "id_materia" => $_POST["id_materia"],
                "fecha" => $_POST["fecha"],
                "profesor" => $_POST["profesor"],
                "nota_final" => $_POST["nota_final"],
                "estado" => $_POST["estado"]
            );

            $resultado = MateriasM::ColocarNotaM($tablaBD, $datosC);

            if ($resultado) {
                echo '<script>
                window.location = "http://localhost/universidad/Estudiantes/Ver-Plan/' . $id_carrera . '/' . $libreta . '";
            </script>';
            }
        }
    }


    static public function VerNotasC($columna, $valor)
    {
        $tablaBD = "notas";
        return MateriasM::VerNotasM($tablaBD, $columna, $valor);
    }

    static public function VerNotas2C($columna, $valor)
    {
        $tablaBD = "notas";
        return MateriasM::VerNotas2M($tablaBD, $columna, $valor);
    }

    // Método para ver nota por alumno y materia
    static public function VerNotaPorAlumnoMateriaC($id_alumno, $id_materia)
    {
        $tablaBD = "notas";
        return MateriasM::VerNotaPorAlumnoMateriaM($tablaBD, $id_alumno, $id_materia);
    }

    public function CambiarNotaC()
    {
        if (isset($_POST["id_alumno"])) {
            $tablaBD = "notas";

            $libreta = $_POST["libreta"];
            $id_carrera = $_POST["id_carrera"];

            $datosC = array(
                "id" => $_POST["nota_id"],
                "fecha" => $_POST["fecha"],
                "profesor" => $_POST["profesor"],
                "estado" => $_POST["estado"],
                "nota_final" => $_POST["nota_final"]
            );

            $resultado = MateriasM::CambiarNotaM($tablaBD, $datosC);

            if ($resultado) {
                echo '<script>
                    window.location = "http://localhost/universidad/Estudiantes/Ver-Plan/' . $id_carrera . '/' . $libreta . '";
                </script>';
            }
        }
    }

    public function InscribirMateriaC()
    {
        if (isset($_POST["id_alumno"]) && isset($_POST["id_materia"]) && isset($_POST["id_comision"])) {
            $tablaBD = "insc_materias";

            $datosC = array(
                "id_alumno" => $_POST["id_alumno"],
                "id_materia" => $_POST["id_materia"],
                "id_comision" => $_POST["id_comision"]
            );

            $resultado = MateriasM::InscribirMateriaM($tablaBD, $datosC);

            if ($resultado === "existe") {
                echo '<script>alert("El alumno ya está inscrito en esta materia.");</script>';
            } elseif ($resultado == true) {
                echo '<script>
                    window.location = "http://localhost/universidad/Materias";
                </script>';
            } else {
                echo '<script>
                    alert("Ocurrió un error al inscribir la materia.");
                </script>';
            }
        } else {
            echo '<script>
                alert("Todos los campos son obligatorios.");
            </script>';
        }
    }

    static public function VerInscMateriasC($columna, $valor)
    {
        $tablaBD = "insc_materias";
        $resultado = MateriasM::VerInscMateriasM($tablaBD, $columna, $valor);
        return $resultado;
    }

    static public function VerInscMaterias2C($columna, $valor)
    {
        $tablaBD = "insc_materias";
        $resultado = MateriasM::VerInscMaterias2M($tablaBD, $columna, $valor);
        return $resultado;
    }

    public function BorrarInscMC()
    {
        $exp = explode("/", $_GET["url"]);
        $id = isset($exp[3]) ? $exp[3] : null;

        if ($id) {
            $tablaBD = "insc_materias";
            $resultado = MateriasM::BorrarInscMM($tablaBD, $id);

            if ($resultado == true) {
                echo '<script>window.location = "http://localhost/universidad/Materias";</script>';
            }
        }
    }

    public function VaciarRegistrosMateriasC()
    {
        if (isset($_POST["E"])) {
            $tablaBD = "insc_materias";
            $resultado = MateriasM::VaciarRegistrosMateriasM($tablaBD);

            if ($resultado == true) {
                echo '<script>window.location = "http://localhost/universidad/Carreras";</script>';
            }
        }
    }

    // Nuevo método controlador para obtener materias con comisiones
    static public function VerMateriasConComisionesC($id_carrera)
    {
        $tablaMaterias = "materias";
        $tablaComisiones = "comisiones";
        return MateriasM::VerMateriasConComisionesM($tablaMaterias, $tablaComisiones, $id_carrera);
    }
}
