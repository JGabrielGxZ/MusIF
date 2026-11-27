<?php 
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/instrumentsController.php';
require_once __DIR__ . '/../controllers/emprestimosController.php';

// Só entra aqui quem estiver logado
if (!isset($_SESSION['matricula'])) {
    header('Location: /musif/views/login.php');
    exit;
}

// Token que protege os formulários (impede que outro site envie um formulário por você)
if (!isset($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(16));
}

// Todo formulário POST precisa devolver o mesmo token
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';
    if (!is_string($token) || !hash_equals($_SESSION['token'], $token)) {
        header('Location: /musif/rote/rote.php?action=inicio');
        exit;
    }
}

$instrumentosController = new InstrumentsController();
$emprestimosController = new EmprestimosController();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'intCriar':
        $instrumentosController->criar();
        break;
    case 'intListar':
        $instrumentosController->listar();
        break;
    case 'intEditar':
        $instrumentosController->editar();
        break;
    case 'intAtualizar':
        $instrumentosController->atualizar();
        break;
    case 'intExcluir':
        $instrumentosController->excluir();
        break;
    case 'intStatus':
        $instrumentosController->status();
        break;
    case 'empListar':
        $emprestimosController->listar();
        break;
    case 'empCriar':
        $emprestimosController->criar();
        break;
    case 'empDevolver':
        $emprestimosController->devolver();
        break;
    default:
        $instrumentosController->inicio();
        break;
}
?>
