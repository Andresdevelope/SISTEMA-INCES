<?php
// procesar_registro.php
// Script para procesar el registro de usuarios

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/registroController.php';

// Iniciar sesión si no está iniciada
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verificar que sea una petición POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // Si no es una solicitud POST, redirigir a la página de login con mensaje de error
    $_SESSION['registro_error'] = true;
    $_SESSION['mensaje'] = "Método no permitido";
    header('Location: ' . BASE_URL . 'views/login.php');
    exit;
}

// Para depuración - guardar los datos recibidos en un archivo de log
error_log("Datos recibidos en procesar_registro.php: " . print_r($_POST, true));

// Verificar que todos los campos requeridos estén presentes
$camposRequeridos = [
    'username' => 'Nombre de usuario',
    'email' => 'Correo electrónico',
    'password' => 'Contraseña',
    'pregunta_seguridad_1' => 'Primera pregunta de seguridad',
    'respuesta_seguridad_1' => 'Respuesta a la primera pregunta de seguridad',
    'pregunta_seguridad_2' => 'Segunda pregunta de seguridad',
    'respuesta_seguridad_2' => 'Respuesta a la segunda pregunta de seguridad'
];

$camposFaltantes = [];
foreach ($camposRequeridos as $campo => $nombre) {
    if (!isset($_POST[$campo]) || trim($_POST[$campo]) === '') {
        $camposFaltantes[] = $nombre;
    }
}

if (!empty($camposFaltantes)) {
    error_log("Campos faltantes en procesar_registro.php: " . implode(', ', $camposFaltantes));
    $respuesta = [
        'success' => false,
        'mensaje' => 'Los siguientes campos son requeridos: ' . implode(', ', $camposFaltantes)
    ];
    
    // Responder con JSON para solicitudes AJAX
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode($respuesta);
        exit;
    }
    
    // Para solicitudes normales, redirigir con mensaje
    $_SESSION['registro_error'] = true;
    $_SESSION['mensaje'] = $respuesta['mensaje'];
    header('Location: ' . BASE_URL . 'views/login.php');
    exit;
}

try {
    // IMPORTANTE: Mantener los mismos nombres de campos que espera el controlador
    // No cambiar los nombres de las claves
    $data = [
        'username' => $_POST['username'],
        'email' => $_POST['email'],
        'password' => $_POST['password'],
        'pregunta_seguridad_1' => $_POST['pregunta_seguridad_1'],
        'respuesta_seguridad_1' => $_POST['respuesta_seguridad_1'],
        'pregunta_seguridad_2' => $_POST['pregunta_seguridad_2'],
        'respuesta_seguridad_2' => $_POST['respuesta_seguridad_2']
    ];

    // Crear instancia del controlador de registro
    $registroController = new RegistroController();
    
    // Procesar el registro
    $resultado = $registroController->registrar($data);

    if ($resultado['success']) {
        // Registro exitoso
        $_SESSION['registro_exitoso'] = true;
        $_SESSION['mensaje'] = $resultado['mensaje'] ?? "Registro exitoso. Ahora puedes iniciar sesión.";
    } else {
        // Error en el registro
        $_SESSION['registro_error'] = true;
        $_SESSION['mensaje'] = $resultado['mensaje'] ?? "Error en el registro.";
    }
    
    // Responder con JSON para solicitudes AJAX
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode($resultado);
        exit;
    }

    // Para solicitudes normales, redirigir con mensaje
    header('Location: ' . BASE_URL . 'views/login.php');
    exit;
} catch (Exception $e) {
    // Registrar el error
    error_log("Error en procesar_registro.php: " . $e->getMessage());
    
    $respuesta = [
        'success' => false,
        'mensaje' => 'Error interno del servidor: ' . $e->getMessage()
    ];
    
    // Establecer mensaje de sesión
    $_SESSION['registro_error'] = true;
    $_SESSION['mensaje'] = $respuesta['mensaje'];
    
    // Responder con JSON para solicitudes AJAX
    if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode($respuesta);
        exit;
    }
    
    // Para solicitudes normales, redirigir con mensaje
    header('Location: ' . BASE_URL . 'views/login.php');
    exit;
}
