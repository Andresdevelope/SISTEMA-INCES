<?php
require_once '../includes/verificar_sesion.php';
require_once 'usuarioController.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $controller = new UsuarioController();
    
    // Si es un registro nuevo
    if (isset($_POST['action']) && $_POST['action'] == 'registrar') {
        // Eliminar el campo action antes de procesar
        unset($_POST['action']);
        
        $resultado = $controller->registrar($_POST);
        // El controlador ya maneja las redirecciones
        exit();
    }
    
    // Si es una edición
    if (isset($_POST['action']) && $_POST['action'] == 'editar' && isset($_POST['id'])) {
        $id = $_POST['id'];
        unset($_POST['action']);
        
        $resultado = $controller->editar($id, $_POST);
        if ($resultado['success']) {
            $_SESSION['success'] = $resultado['mensaje'];
            header('Location: ../views/usuario/listar.php');
        } else {
            $_SESSION['error'] = $resultado['mensaje'];
            header('Location: ../views/usuario/editar.php?id=' . $id);
        }
        exit();
    }
}

// Si no hay acción válida, redirigir a la lista
header('Location: ../views/usuario/listar.php');
exit();
