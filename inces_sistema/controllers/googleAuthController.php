<?php
// googleAuthController.php
// Controlador para manejar la autenticación con Google

require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../config/google_auth_config.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/loginController.php';

// Verificar si ya se inició la sesión
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cargar la biblioteca de Google
require_once __DIR__ . '/../vendor/autoload.php';

class GoogleAuthController {
    private $client;
    private $loginController;
    
    public function __construct() {
        // Inicializar el cliente de Google
        $this->client = new Google_Client();
        $this->client->setClientId(GOOGLE_CLIENT_ID);
        $this->client->setClientSecret(GOOGLE_CLIENT_SECRET);
        $this->client->setRedirectUri(GOOGLE_REDIRECT_URI);
        $this->client->addScope('email');
        $this->client->addScope('profile');
        
        $this->loginController = new LoginController();
    }
    
    public function getAuthUrl() {
        return $this->client->createAuthUrl();
    }
    
    public function handleCallback() {
        if (isset($_GET['code'])) {
            try {
                // Intercambiar código por token de acceso
                $token = $this->client->fetchAccessTokenWithAuthCode($_GET['code']);
                $this->client->setAccessToken($token);
                
                // Obtener datos del usuario
                $google_oauth = new Google_Service_Oauth2($this->client);
                $google_account_info = $google_oauth->userinfo->get();
                
                // Extraer información relevante
                $email = $google_account_info->getEmail();
                $name = $google_account_info->getName();
                
                // Verificar si el usuario ya existe en la base de datos
                $usuario = new Usuario();
                $usuario_existente = $usuario->buscarPorEmail($email);
                
                if ($usuario_existente) {
                    // Usuario ya existe, iniciar sesión
                    $this->loginWithGoogle($usuario_existente);
                } else {
                    // Usuario no existe, registrarlo
                    $this->registerWithGoogle($email, $name);
                }
                
            } catch (Exception $e) {
                $_SESSION['error_message'] = "Error al autenticar con Google: " . $e->getMessage();
                header('Location: ' . BASE_URL . 'views/login.php');
                exit();
            }
        } else {
            header('Location: ' . BASE_URL . 'views/login.php');
            exit();
        }
    }
    
    private function loginWithGoogle($usuario_data) {
        // Iniciar sesión con los datos del usuario
        $_SESSION['usuario_id'] = $usuario_data['id'];
        $_SESSION['nombre_usuario'] = $usuario_data['nombre'];
        $_SESSION['email'] = $usuario_data['email'];
        $_SESSION['rol'] = $usuario_data['rol'];
        $_SESSION['ultimo_acceso'] = time();
        
        // Redirigir al dashboard
        header('Location: ' . BASE_URL . 'views/dashboard.php');
        exit();
    }
    
    private function registerWithGoogle($email, $name) {
        // Generar un nombre de usuario basado en el email
        $username = explode('@', $email)[0];
        
        // Generar una contraseña aleatoria (el usuario no la necesitará para iniciar sesión)
        $password = bin2hex(random_bytes(8));
        
        // Crear nuevo usuario
        $usuario = new Usuario();
        $resultado = $usuario->registrar([
            'username' => $username,
            'email' => $email,
            'password' => $password,
            'nombre' => $name,
            'google_auth' => 1 // Marcar que se registró con Google
        ]);
        
        if ($resultado['success']) {
            // Iniciar sesión automáticamente
            $usuario_data = $usuario->buscarPorEmail($email);
            $this->loginWithGoogle($usuario_data);
        } else {
            $_SESSION['error_message'] = "Error al registrar usuario con Google: " . $resultado['mensaje'];
            header('Location: ' . BASE_URL . 'views/login.php');
            exit();
        }
    }
}

// Instanciar el controlador
$googleAuthController = new GoogleAuthController();

// Si es una solicitud de callback, manejarla
if (isset($_GET['code'])) {
    $googleAuthController->handleCallback();
} else {
    // Si no, redirigir a la URL de autenticación de Google
    header('Location: ' . $googleAuthController->getAuthUrl());
    exit();
}
?>