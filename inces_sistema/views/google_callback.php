<?php
// google_callback.php
// Maneja la respuesta de autenticación de Google

require_once '../config.php';
require_once '../models/Usuario.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Verificar que recibimos el código de autorización
if (!isset($_GET['code'])) {
    $_SESSION['error_message'] = "No se recibió el código de autorización de Google.";
    header('Location: ' . BASE_URL . 'views/login.php');
    exit();
}

// Configuración para Google OAuth
$google_client_id = 'TU_CLIENT_ID_AQUI';
$google_client_secret = 'TU_CLIENT_SECRET_AQUI';
$google_redirect_uri = BASE_URL . 'views/google_callback.php';
// Obtener el token de acceso
$token_url = 'https://oauth2.googleapis.com/token';
$post_data = [
    'code' => $_GET['code'],
    'client_id' => $google_client_id,
    'client_secret' => $google_client_secret,
    'redirect_uri' => $google_redirect_uri,
    'grant_type' => 'authorization_code'
];

$ch = curl_init($token_url);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($post_data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
curl_close($ch);

$token_data = json_decode($response, true);

if (!isset($token_data['access_token'])) {
    $_SESSION['error_message'] = "Error al obtener el token de acceso: " . ($token_data['error'] ?? 'Error desconocido');
    header('Location: ' . BASE_URL . 'views/login.php');
    exit();
}
// Obtener información del usuario
$user_info_url = 'https://www.googleapis.com/oauth2/v2/userinfo';
$ch = curl_init($user_info_url);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $token_data['access_token']]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$response = curl_exec($ch);
curl_close($ch);

$user_info = json_decode($response, true);

if (!isset($user_info['email'])) {
    $_SESSION['error_message'] = "No se pudo obtener la información del usuario de Google.";
    header('Location: ' . BASE_URL . 'views/login.php');
    exit();
}
// Verificar si el usuario ya existe en nuestra base de datos
$usuario = new Usuario();
$usuario_existente = $usuario->buscarPorEmail($user_info['email']);

if ($usuario_existente) {
    // Usuario ya existe, iniciar sesión
    $_SESSION['usuario_id'] = $usuario_existente['id_usuario'];
    $_SESSION['nombre_usuario'] = $usuario_existente['nombre_usuario'];
    $_SESSION['email'] = $usuario_existente['correo_electronico'];
    $_SESSION['rol'] = $usuario_existente['tipo_usuario'];
    $_SESSION['ultimo_acceso'] = time();
    
    header('Location: ' . BASE_URL . 'views/dashboard.php');
    exit();
} else {
    // Usuario no existe, registrarlo
    // Generar un nombre de usuario basado en el email o usar el nombre de Google
    $username = explode('@', $user_info['email'])[0];
    $nombre = $user_info['name'] ?? $username;
    
    // Generar una contraseña aleatoria (el usuario no la necesitará)
    $password = bin2hex(random_bytes(8));
    
    // Registrar nuevo usuario
    $resultado = $usuario->registrar([
        'nombre_usuario' => $username,
        'correo_electronico' => $user_info['email'],
        'contrasena' => $password,
        'tipo_usuario' => 'Auxiliar', // Por defecto, usuario normal
        'google_auth' => 1 // Marcar que se registró con Google
    ]);
    
    if ($resultado['success']) {
        // Buscar el usuario recién creado para obtener su ID
        $nuevo_usuario = $usuario->buscarPorEmail($user_info['email']);
        
        if ($nuevo_usuario) {
            // Iniciar sesión con el nuevo usuario
            $_SESSION['usuario_id'] = $nuevo_usuario['id_usuario'];
            $_SESSION['nombre_usuario'] = $nuevo_usuario['nombre_usuario'];
            $_SESSION['email'] = $nuevo_usuario['correo_electronico'];
            $_SESSION['rol'] = $nuevo_usuario['tipo_usuario'];
            $_SESSION['ultimo_acceso'] = time();
            
            header('Location: ' . BASE_URL . 'views/dashboard.php');
            exit();
        } else {
            $_SESSION['error_message'] = "Error al recuperar el usuario recién creado.";
            header('Location: ' . BASE_URL . 'views/login.php');
            exit();
        }
    } else {
        $_SESSION['error_message'] = "Error al registrar usuario con Google: " . $resultado['mensaje'];
        header('Location: ' . BASE_URL . 'views/login.php');
        exit();
    }
}
