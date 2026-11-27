<?php
    require_once __DIR__ .'/../config/config.php';
    require_once __DIR__ . '/../models/instrumentsModel.php';
    require_once __DIR__ . '/../models/emprestimosModel.php';
    class EmprestimosController {
        private PDO $conn;
        private InstrumentsModel $instrumentsModel;
        private EmprestimosModel $emprestimosModel;

        public function __construct() {
            $database = new db();
            $this->conn = $database->conectar();
            $this->instrumentsModel = new InstrumentsModel($this->conn);
            $this->emprestimosModel = new EmprestimosModel($this->conn);
        }

        public function listar() {
            $disponiveis = $this->instrumentsModel->listarDisponiveis();
            $emprestimos = $this->emprestimosModel->listarAbertos();
            $historico = $this->emprestimosModel->listarHistorico();

            include __DIR__ . '/../views/index.php';
        }

        public function criar() {
            $idInstrumento = (int) ($_POST['instrumento'] ?? 0);
            $matricula = trim($_POST['mat'] ?? '');
            $nome = trim($_POST['name'] ?? '');

            if ($idInstrumento === 0 || $matricula === '' || $nome === '') {
                header("Location: /musif/rote/rote.php?action=empListar&erro=1");
                exit;
            }

            // A matrícula só pode ter números
            if (!preg_match('/^[0-9]{1,20}$/', $matricula)) {
                header("Location: /musif/rote/rote.php?action=empListar&erro=2");
                exit;
            }

            $resultado = $this->emprestimosModel->emprestar($idInstrumento, $matricula, $nome, (int) $_SESSION['usuario_id']);

            if ($resultado === true) {
                header("Location: /musif/rote/rote.php?action=empListar&ok=1");
            } else {
                header("Location: /musif/rote/rote.php?action=empListar&erro=3");
            }
            exit;
        }

        public function devolver() {
            $id = (int) ($_POST['id'] ?? 0);
            $obs = trim($_POST['obs'] ?? '');

            if ($id > 0 && $this->emprestimosModel->devolver($id, $obs)) {
                header("Location: /musif/rote/rote.php?action=empListar&ok=2");
            } else {
                header("Location: /musif/rote/rote.php?action=empListar&erro=4");
            }
            exit;
        }
    }
?>
