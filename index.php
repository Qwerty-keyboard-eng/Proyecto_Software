<?php

include_once 'backend/controller/usercontroller.php'; 

$controller = new UserController();
$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : null;

switch ($action) {
    case 'list':
        $controller->listarUsuarios();
        break;

    case 'create':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->guardarUsuario();
        } else {
            $controller->mostrarFormularioUsuario(null);
        }
        break;

    case 'edit':
        if (!$id) {
            $controller->listarUsuarios();
            break; 
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $controller->guardarUsuario();
        } else {
            $controller->mostrarFormularioUsuario($id);
        }
        break;

    case 'delete':
        if ($id) {
            $controller->darDeBaja($id);
        } else {
            $controller->listarUsuarios();
        }
        break;
        
    default:
        $controller->listarUsuarios();
        break;

    case 'debug': // Nuevo caso para el test
        $controller->debug_test();
        break;
}
?>