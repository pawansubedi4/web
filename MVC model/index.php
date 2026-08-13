<?php
require_once "database.php";
require_once "controller.php";
$controller = new StudentController($connection);
$action = $_GET['action'] ?? 'register';
switch ($action) {
    case 'register':
        $controller->register();
        break;
    case 'display':
        $controller->display();
        break;
    case 'edit':
        $id = $_GET['id'];
        $controller->edit($id);
        break;
    case 'delete':
        $id = $_GET['id'];
        $controller->delete($id);
        break;
    default:
        $controller->register();
        break;
}
?>