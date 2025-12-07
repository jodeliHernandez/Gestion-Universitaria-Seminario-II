<?php

require_once "../Controladores/usuariosC.php";
require_once "../Modelos/usuariosM.php";

class UsuariosA {

    public $Uid;
    public $verificarLibreta;

    public function EditarUsuariosA() {
        $columna = "id";
        $valor = $this->Uid;

        $resultado = UsuariosC::VerUsuariosC($columna, $valor);

        header('Content-Type: application/json');
        echo json_encode($resultado);
    }

    public function VerificarLibreta() {
        $columna = "libreta";
        $valor = $this->verificarLibreta;

        $resultado = UsuariosC::VerUsuariosC($columna, $valor);

        header('Content-Type: application/json');
        echo json_encode($resultado);
    }
}

// Procesar peticiones POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST["Uid"])) {
        $editarU = new UsuariosA();
        $editarU->Uid = $_POST["Uid"];
        $editarU->EditarUsuariosA();
    } elseif (isset($_POST["verificarLibreta"])) {
        $verificarU = new UsuariosA();
        $verificarU->verificarLibreta = $_POST["verificarLibreta"];
        $verificarU->VerificarLibreta();
    } else {
        // Opcional: respuesta para petición POST inválida
        header('Content-Type: application/json');
        echo json_encode(["error" => "Parámetros inválidos"]);
    }
} else {
    // Opcional: respuesta para métodos que no sean POST
    header('Content-Type: application/json');
    echo json_encode(["error" => "Método no permitido"]);
}
