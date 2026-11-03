<?php 
require_once __DIR__ . '/../controllers/instrumentsController.php';
$controller = new InstrumentsController();
$action = $_GET['action'] ?? 'listar';

switch ($action) {
    case 'criar':
        $controller->criar();
        break;
    // case 'excluir':
    //     $controller->excluir();
    //     break;
    // case 'editar':
    //     $controller->editar();
    //     break;
    default:
        $controller->listar();
        break;
}
?>