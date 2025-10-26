<?php
// Definisikan path yang benar (koreksi dari 'DIR.')
define('__ROOT__', dirname(__DIR__));

// Sertakan controller
// (Pastikan path di controller dan model juga menggunakan __DIR__)
include_once(__ROOT__ . '/controllers/TodoController.php');

if (isset($_GET['page'])) {
    $page = $_GET['page'];
} else {
    $page = 'index';
}

$todoController = new TodoController();
switch ($page) {
    case 'index':
        $todoController->index();
        break;
    case 'create':
        $todoController->create();
        break;
    case 'update':
        $todoController->update();
        break;
    case 'delete':
        $todoController->delete();
        break;
    // Route baru untuk Fitur 6
    case 'updateOrder':
        $todoController->updateOrder();
        break;
}