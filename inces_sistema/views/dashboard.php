<?php
// Iniciar la sesión al comienzo
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Incluir archivos necesarios con rutas relativas
require_once __DIR__ . '/../includes/verificar_sesion.php';
require_once __DIR__ . '/../config.php';

// Título de la página
$page_title = "Panel de Administración - Sistema INCES";

// Verificar si el usuario está logueado
if (!isset($_SESSION['usuario_id'])) {
    header('Location: ' . BASE_URL . 'views/login.php');
    exit();
}

// Obtener el rol del usuario para control de acceso
$rol_usuario = isset($_SESSION['tipo_usuario']) ? strtolower(trim($_SESSION['tipo_usuario'])) : 'auxiliar';
$es_administrador = ($rol_usuario === 'administrador');

// Incluir el encabezado común
require_once __DIR__ . '/../includes/header.php';
?>

<body data-user-role="<?= htmlspecialchars($rol_usuario, ENT_QUOTES, 'UTF-8') ?>">

<!-- Contenido principal sin banner -->
<div class="container mt-3">
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-3">
                <div class="card-header bg-primary text-white text-center">
                    <?php
                    $nombre_usuario = isset($_SESSION['nombre_usuario']) ? htmlspecialchars($_SESSION['nombre_usuario'], ENT_QUOTES, 'UTF-8') : 'Usuario';
                    ?>
                    <h2 id="welcome-message">Bienvenido, <?= $nombre_usuario; ?>!</h2>
                    <small id="role-text" class="d-block mt-1">Rol: <?= ucfirst(htmlspecialchars($rol_usuario, ENT_QUOTES, 'UTF-8')) ?></small>
                </div>
                <div class="card-body">
                    <p id="menu-text" class="text-center">Utiliza el menú de navegación para gestionar los participantes, cursos, usuarios y formadores.</p>
                    <div class="nav-menu">
                        <a href="<?= BASE_URL; ?>views/participante/listar.php" class="btn btn-light btn-sm">
                            <i class="fas fa-users"></i> Gestionar Participantes
                        </a>
                        <a href="<?= BASE_URL; ?>views/formacion/listar.php" class="btn btn-light btn-sm">
                            <i class="fas fa-book"></i> Gestionar Formaciones
                        </a>
                        <a href="<?= BASE_URL; ?>views/instructor/listar.php" class="btn btn-light btn-sm">
                            <i class="fas fa-chalkboard-teacher"></i> Gestionar Instructores
                        </a>
                        <?php if ($es_administrador): ?>
                            <a href="<?= BASE_URL; ?>views/usuario/listar.php" class="btn btn-light btn-sm admin-button">
                                <i class="fas fa-user"></i> Gestionar Usuarios
                            </a>
                        <?php else: ?>
                            <a href="#" class="btn btn-light btn-sm restricted-feature disabled" aria-disabled="true">
                                <i class="fas fa-user"></i> Gestionar Usuarios
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Información adicional -->
<div class="container mt-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card mb-3">
                <div class="card-header bg-primary text-white text-center">
                    <h5>Participantes Registrados</h5>
                </div>
                <div class="card-body text-center">
                    <h1 id="contador-participantes" class="display-4 mb-3">
                        <span>0</span>
                    </h1>
                    <i class="fas fa-users fa-lg text-primary mr-3"></i>
                    <p class="text-muted">Participantes registrados</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script>
$(document).ready(function() {
    function actualizarContador() {
        $.ajax({
            url: '../includes/contador_participantes.php',
            method: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.success) {
                    $('#contador-participantes').text(response.count);
                } else {
                    $('#contador-participantes').text('Error');
                }
            },
            error: function() {
                $('#contador-participantes').text('Error de conexión');
            }
        });
    }

    // Actualizar al cargar
    actualizarContador();

    // Actualizar cada 5 segundos
    setInterval(actualizarContador, 5000);
});
</script>

<!-- Estilos adicionales -->
<style>
body {
    background-color: #e9ecef;
}
.card {
    border-radius: 10px;
    transition: transform 0.2s;
}
.card:hover {
    transform: scale(1.05);
}
.nav-menu {
    background-color: #007bff;
    padding: 10px;
    border-radius: 5px;
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
}
.nav-menu a {
    margin: 5px;
}
.restricted-feature.disabled {
    opacity: 0.6;
    cursor: not-allowed;
}
</style>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>