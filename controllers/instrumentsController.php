<?php
    require_once __DIR__ ."/../config/config.php";
    require_once __DIR__ . "/../models/instrumentsModel.php"; 
    class InstrumentsController {
        private PDO $conn;
        private InstrumentsModel $instrumentsModel;

        public function __construct() {
            $database = new db();
            $this->conn = $database->conectar();
            $this->instrumentsModel = new InstrumentsModel($this->conn);
        }

        public function criar() {
            $nome = trim($_POST['name'] ?? '');
            $modelo = trim($_POST['modelo'] ?? '');
        
            if ($nome !== '' && $modelo !== '') {
                $resultado = $this->instrumentsModel->criar($nome, $modelo);
                if ($resultado === true) {
                    header("Location: /musif/rote/rote.php?action=intListar");
                    exit;

                }
            } else {
                header("Location: /musif/rote/rote.php?action=intListar&erro=1");
                exit;
            }
        }

        public function listar() {
            $instrumentos = $this->instrumentsModel->listar();

            include __DIR__ . '/../views/index.php';
            

        }
    }
?>