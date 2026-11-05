<?php 
require_once __DIR__ . '/../controllers/instrumentsController.php';
$instrumentosController = new InstrumentsController();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'intCriar':
        $instrumentosController->criar();
        break;
    case 'intListar':
        $instrumentosController->listar();
        break;
    // case 'excluir':
    //     $controller->excluir();
    //     break;
    // case 'editar':
    //     $controller->editar();
    //     break;
    default:
        break;
}
?>