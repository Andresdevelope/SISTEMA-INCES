<?php
// verificar_sesion.php

// 1. Control seguro de sesiones
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_lifetime' => 86400,
        'cookie_secure'   => false,
        'cookie_httponly' => true
    ]);
}

// 2. Verificar autenticación
if (!isset($_SESSION['usuario_id'])) {
    $login_url = "http://" . $_SERVER['HTTP_HOST'] . "/sistema_definitivo/inces_sistema/views/login.php";
    
    if (!headers_sent()) {
        header("HTTP/1.1 401 Unauthorized");
        header("Location: " . $login_url);
    } else {
        echo '<script>window.location.href="' . $login_url . '"</script>';
    }
    exit();
}

// 3. Control de inactividad (30 minutos)
$tiempo_inactividad = 1800;
if (isset($_SESSION['ultimo_acceso']) && (time() - $_SESSION['ultimo_acceso'] > $tiempo_inactividad)) {
    session_unset();
    session_destroy();
    header("Location: /sistema_definitivo/inces_sistema/views/login.php?error=Sesión expirada");
    exit();
}

// 4. Actualizar tiempo de actividad
$_SESSION['ultimo_acceso'] = time();

// 5. Verificación SOLO para sección de usuarios
$ruta_actual = $_SERVER['PHP_SELF'];

// Si está intentando acceder a la sección de usuarios y NO es Administrador
if (strpos($ruta_actual, '/usuario/') !== false && $_SESSION['tipo_usuario'] !== 'Administrador') {

    $dashboard_url = "http://" . $_SERVER['HTTP_HOST'] . "/sistema_definitivo/inces_sistema/views/dashboard.php?error=Acceso restringido a usuarios";
    
    if (!headers_sent()) {
        header("Location: " . $dashboard_url);
    } else {
        echo '<script>window.location.href="' . $dashboard_url . '"</script>';
    }
    exit();
}
