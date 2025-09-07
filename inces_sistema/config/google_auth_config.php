<?php
// google_auth_config.php
// Configuración para la autenticación con Google

// Credenciales de Google OAuth
define('GOOGLE_CLIENT_ID', 'TU_CLIENT_ID_AQUI');
define('GOOGLE_CLIENT_SECRET', 'TU_CLIENT_SECRET_AQUI');
define('GOOGLE_REDIRECT_URI', BASE_URL . 'controllers/googleAuthController.php');

// Scopes requeridos
define('GOOGLE_SCOPES', [
    'email',
    'profile'
]);
?>