<?php
    require_once __DIR__ .'/../config/config.php';
    require_once __DIR__ . '/../models/instrumentsModel.php'; 
    class InstrumentsController {
        private PDO $conn;
        private InstrumentsModel $instrumentsModel;

        public function __construct() {
            $database = new db();
            $this->conn = $database->conectar();
            $this->instrumentsModel = new InstrumentsModel($this->conn);
        }

        public function inicio() {
            $contagem = $this->instrumentsModel->contar();

            include __DIR__ . '/../views/index.php';
        }

        public function criar() {
            $nome = trim($_POST['name'] ?? '');
            $modelo = trim($_POST['modelo'] ?? '');
            $marca = trim($_POST['marca'] ?? '');
            $cor = trim($_POST['cor'] ?? '');
            $estado = $_POST['estado'] ?? '';
            $patrimonio = trim($_POST['patrimonio'] ?? '');
            $quantidade = (int) ($_POST['quantidade'] ?? 1);

            // Campo opcional vazio vira NULL no banco
            $marca = $marca !== '' ? $marca : null;
            $cor = $cor !== '' ? $cor : null;
            $patrimonio = $patrimonio !== '' ? $patrimonio : null;

            // A quantidade tem que ficar entre 1 e 100
            if ($quantidade < 1 || $quantidade > 100) {
                header("Location: /musif/rote/rote.php?action=intListar&erro=6");
                exit;
            }

            // O patrimônio é único: não dá para repetir o mesmo em várias unidades
            if ($quantidade > 1 && $patrimonio !== null) {
                header("Location: /musif/rote/rote.php?action=intListar&erro=5");
                exit;
            }
        
            if ($nome !== '' && $modelo !== '' && in_array($estado, ['bom', 'regular', 'ruim'], true)) {
                try {
                    $resultado = $this->instrumentsModel->criar($nome, $modelo, $marca, $cor, $estado, $patrimonio, $quantidade);
                    if ($resultado === true) {
                        header("Location: /musif/rote/rote.php?action=intListar&ok=1&qtd=" . $quantidade);
                        exit;
                    }
                } catch (PDOException $e) {
                    // Cai aqui, por exemplo, quando o patrimônio já existe
                    header("Location: /musif/rote/rote.php?action=intListar&erro=2");
                    exit;
                }
            } else {
                header("Location: /musif/rote/rote.php?action=intListar&erro=1");
                exit;
            }
        }

        public function listar() {
            $busca = trim($_GET['busca'] ?? '');
            $status = $_GET['status'] ?? '';
            if (!in_array($status, ['disponivel', 'emprestado', 'manutencao'], true)) {
                $status = '';
            }

            $instrumentos = $this->instrumentsModel->listar($busca, $status);
            $resumo = $this->instrumentsModel->resumo();

            include __DIR__ . '/../views/index.php';
            

        }

        // Abre a lista com o formulário já preenchido para editar
        public function editar() {
            $id = (int) ($_GET['id'] ?? 0);
            $instrumentoEditar = $this->instrumentsModel->buscar($id);

            if ($instrumentoEditar === false) {
                header("Location: /musif/rote/rote.php?action=intListar");
                exit;
            }

            $busca = '';
            $status = '';
            $instrumentos = $this->instrumentsModel->listar();
            $resumo = $this->instrumentsModel->resumo();

            include __DIR__ . '/../views/index.php';
        }

        public function atualizar() {
            $id = (int) ($_POST['id'] ?? 0);
            $nome = trim($_POST['name'] ?? '');
            $modelo = trim($_POST['modelo'] ?? '');
            $marca = trim($_POST['marca'] ?? '');
            $cor = trim($_POST['cor'] ?? '');
            $estado = $_POST['estado'] ?? '';
            $patrimonio = trim($_POST['patrimonio'] ?? '');

            $marca = $marca !== '' ? $marca : null;
            $cor = $cor !== '' ? $cor : null;
            $patrimonio = $patrimonio !== '' ? $patrimonio : null;

            if ($id > 0 && $nome !== '' && $modelo !== '' && in_array($estado, ['bom', 'regular', 'ruim'], true)) {
                try {
                    $this->instrumentsModel->editar($id, $nome, $modelo, $marca, $cor, $estado, $patrimonio);
                    header("Location: /musif/rote/rote.php?action=intListar&ok=2");
                    exit;
                } catch (PDOException $e) {
                    header("Location: /musif/rote/rote.php?action=intListar&erro=2");
                    exit;
                }
            } else {
                header("Location: /musif/rote/rote.php?action=intListar&erro=1");
                exit;
            }
        }

        public function excluir() {
            $id = (int) ($_POST['id'] ?? 0);

            if ($this->instrumentsModel->excluir($id)) {
                header("Location: /musif/rote/rote.php?action=intListar&ok=3");
            } else {
                header("Location: /musif/rote/rote.php?action=intListar&erro=3");
            }
            exit;
        }

        public function status() {
            $id = (int) ($_POST['id'] ?? 0);
            $status = $_POST['status'] ?? '';

            if (in_array($status, ['disponivel', 'manutencao'], true) && $this->instrumentsModel->mudarStatus($id, $status)) {
                header("Location: /musif/rote/rote.php?action=intListar&ok=4");
            } else {
                header("Location: /musif/rote/rote.php?action=intListar&erro=4");
            }
            exit;
        }
    }
?>
