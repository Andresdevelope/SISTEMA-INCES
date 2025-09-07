
<?php
session_start(); // Iniciar sesión para mantener el estado
require_once 'config.php';

if (!isset($_GET['token'])) {
    die("Token no proporcionado.");
}

$token = $_GET['token'];
try {
    $stmt = $conn->prepare("SELECT id_usuario, token_expira, pregunta_seguridad_1, respuesta_seguridad_1, pregunta_seguridad_2, respuesta_seguridad_2 FROM usuario WHERE token_recuperacion = ?");
    $stmt->execute([$token]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Error en la consulta: " . $e->getMessage());
}

if (!$user || strtotime($user['token_expira']) < time()) {
    die("El token es inválido o ha expirado.");
}

// Manejar verificación de preguntas
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['respuesta_1'])) {
    if (strtolower(trim($_POST['respuesta_1'])) === strtolower(trim($user['respuesta_seguridad_1'])) && 
        strtolower(trim($_POST['respuesta_2'])) === strtolower(trim($user['respuesta_seguridad_2']))) {
        $_SESSION['preguntas_verificadas'] = true;
        header("Location: reset_password.php?token=$token"); // Redirigir para limpiar POST
        exit;
    } else {
        $error = "Las respuestas de seguridad son incorrectas.";
    }
}

// Manejar cambio de contraseña
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['password'])) {
    if (!isset($_SESSION['preguntas_verificadas'])) {
        die("Acceso no autorizado");
    }
    
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];

    if ($password !== $password_confirm) {
        $error = "Las contraseñas no coinciden.";
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $conn->prepare("UPDATE usuario SET contrasena = ?, token_recuperacion = NULL, token_expira = NULL WHERE id_usuario = ?");
            $stmt->execute([$hashed, $user['id_usuario']]);
            
            // Limpiar sesión y establecer variable de éxito
            unset($_SESSION['preguntas_verificadas']);
            $success = true;
        } catch (PDOException $e) {
            $error = "Error al actualizar la contraseña.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Restablecer Contraseña</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Condensed:wght@400;600;700&family=SF+Pro+Display:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --bs-primary: #0A2946; /* Azul Profundo */
            --bs-accent: #3AB7B0;  /* Turquesa Operacional */
            --bs-bg-card: rgba(255, 255, 255, 0.92); /* Blanco Institucional semitransparente */
            --bs-success: #28a745; /* Color verde para éxito */
        }
        body {
            background: linear-gradient(135deg, #0A2946, #3AB7B0);
            font-family: 'SF Pro Display', sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        /* Preloader */
        #preloader {
            position: fixed;
            top:0;
            left:0;
            right:0;
            bottom:0;
            background: var(--bs-primary);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        /* Tarjeta del formulario con Glassmorphism y borde luminoso */
        .card-custom {
            background: var(--bs-bg-card);
            border: 1px solid transparent;
            border-radius: 1rem;
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            box-shadow: 0 4px 8px rgba(10,41,70,0.08);
            transition: transform 0.3s ease;
            animation: glowing 2s infinite;
            overflow: hidden; /* Añadido para contener el encabezado dentro de los bordes redondeados */
        }
        .card-custom:hover {
            transform: translateY(-5px);
        }
        @keyframes glowing {
            0% {
                box-shadow: 0 0 5px var(--bs-accent);
            }
            50% {
                box-shadow: 0 0 20px var(--bs-accent);
            }
            100% {
                box-shadow: 0 0 5px var(--bs-accent);
            }
        }
        .card-header-custom {
            background: linear-gradient(135deg, #3AB7B0, #0A2946);
            color: #FFFFFF;
            text-align: center;
            font-size: 1.5rem;
            font-family: 'IBM Plex Sans Condensed', sans-serif;
            font-weight: 600;
            /* Eliminamos los border-radius específicos para que se ajuste a la tarjeta padre */
            border-radius: 0;
        }
        /* Inputs con iconos */
        .input-group-text {
            background: transparent;
            border: none;
            color: var(--bs-primary);
        }
        .form-control {
            border-radius: 50px;
            border: 1px solid #ced4da;
        }
        .form-control:focus {
            border-color: var(--bs-primary);
            box-shadow: 0 0 0 2px rgba(10,41,70,0.3);
        }
        /* Botón de acceso */
        .btn-custom {
            border-radius: 50px;
            transition: transform 0.2s ease;
        }
        .btn-custom:hover {
            transform: scale(1.03);
        }
        /* Checkbox recordar usuario rediseñado */
        .form-check-input:checked {
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
        }
        /* Divider personalizado */
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
        }
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #dee2e6;
        }
        .divider:not(:empty)::before {
            margin-right: .75rem;
        }
        .divider:not(:empty)::after {
            margin-left: .75rem;
        }
        /* Estilos para el texto con gradiente animado */
        .animated-gradient-text {
            display: inline-block;
            background-size: 300% 100%;
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent !important;
            animation: gradient-animation linear infinite;
            font-weight: inherit;
            text-shadow: none !important;
        }

        @keyframes gradient-animation {
            0% {
                background-position: 0% 50%;
            }
            50% {
                background-position: 100% 50%;
            }
            100% {
                background-position: 0% 50%;
            }
        }

        /* Estilos específicos para el título del sistema */
        .system-title {
            font-family: 'IBM Plex Sans Condensed', sans-serif;
            font-size: 2.5rem;
            font-weight: 800;
            letter-spacing: 2px;
            text-align: center;
            display: block;
            margin: 0 auto;
            position: relative;
        }
        /* Estilos para el logo profesional */
        .logo-image {
            width: 120px;
            height: auto;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.3);
            transition: transform 0.3s ease;
        }
        .logo-image:hover {
            transform: scale(1.05);
        }
        /* Estilos para la cabecera profesional */
        .navbar {
            border-bottom: 2px solid rgba(255,255,255,0.3);
        }
        .system-title {
            color: #FFFFFF;
            text-shadow: 1px 1px 3px rgba(0,0,0,0.5);
        }
        /* Estilos personalizados para el modal de recuperación */
        .modal-content {
            border-radius: 1rem;
            box-shadow: 0 8px 16px rgba(0,0,0,0.25);
            border: none;
        }
        .modal-header {
            background: linear-gradient(45deg, var(--bs-accent), var(--bs-primary));
            color: #ffffff;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
        }
        .modal-body {
            background-color: #fefefe;
            padding: 2rem;
        }
        /* Mejorar el botón del formulario */
        #formRecuperar button {
            font-weight: 600;
        }
        /* Estilos para el footer */
        footer {
            margin-top: auto;
            background: linear-gradient(135deg, #0D3B66, #1D2D44);
            color: white;
            padding: 20px 0;
            border-top: 2px solid rgba(255,255,255,0.3);
            box-shadow: 0 -4px 8px rgba(0,0,0,0.2);
        }
        /* Ajuste para el contenido principal */
        main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 0;
        }

        /* Estilos para la animación de éxito */
        #success-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.9);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            opacity: 0;
            visibility: hidden; /* Ocultar completamente el elemento */
            transition: opacity 0.3s ease, visibility 0.3s ease;
            pointer-events: none; /* No interceptar eventos de mouse cuando está oculto */
        }

        #success-animation.show {
            opacity: 1;
            visibility: visible; /* Hacer visible cuando se muestra */
            pointer-events: auto; /* Permitir eventos de mouse cuando está visible */
        }

        .checkmark-circle {
            width: 150px;
            height: 150px;
            position: relative;
            display: inline-block;
            vertical-align: top;
            margin-bottom: 20px;
        }

        .checkmark-circle .background {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            background: var(--bs-success);
            position: absolute;
            transform: scale(0);
            animation: fill-animation 0.4s ease-in-out 0.3s forwards;
        }

        .checkmark-circle .checkmark {
            border-radius: 5px;
        }

        .checkmark-circle .checkmark.draw:after {
            animation-delay: 0.7s;
            animation-duration: 0.8s;
            animation-timing-function: ease;
            animation-name: checkmark;
            transform: scaleX(-1) rotate(135deg);
            animation-fill-mode: forwards;
        }

        .checkmark-circle .checkmark:after {
            opacity: 0;
            height: 75px;
            width: 37.5px;
            transform-origin: left top;
            border-right: 15px solid white;
            border-top: 15px solid white;
            content: '';
            left: 30px;
            top: 75px;
            position: absolute;
        }

        .success-message {
            font-size: 24px;
            font-weight: 600;
            color: var(--bs-success);
            margin-top: 20px;
            text-align: center;
            opacity: 0;
            transform: translateY(20px);
            animation: fade-in 0.5s ease-in-out 1.2s forwards;
        }

        @keyframes checkmark {
            0% {
                height: 0;
                width: 0;
                opacity: 0;
            }
            40% {
                height: 0;
                width: 37.5px;
                opacity: 1;
            }
            100% {
                height: 75px;
                width: 37.5px;
                opacity: 1;
            }
        }

        @keyframes fill-animation {
            0% {
                transform: scale(0);
            }
            100% {
                transform: scale(1);
            }
        }

        @keyframes fade-in {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <!-- Preloader -->
    <div id="preloader">
        <div class="spinner-border text-warning" role="status">
            <span class="visually-hidden">Cargando...</span>
        </div>
    </div>

    <?php if(isset($success) && $success): ?>
    <!-- Animación de éxito (solo se muestra cuando hay éxito) -->
    <div id="success-animation">
        <div class="checkmark-circle">
            <div class="background"></div>
            <div class="checkmark draw"></div>
        </div>
        <div class="success-message">
            <p>¡Tu contraseña ha sido actualizada correctamente!</p>
            <p>Ya puedes iniciar sesión con tus nuevas credenciales.</p>
        </div>
    </div>
    <?php endif; ?>

    <header>
        <nav class="navbar navbar-expand-lg" style="background: linear-gradient(135deg, #0D3B66, #1D2D44); box-shadow: 0 4px 8px rgba(0,0,0,0.2);">
            <div class="container-fluid d-flex justify-content-between align-items-center py-3">
                <a class="navbar-brand" href="#">
                    <img src="inces_sistema/assets/img/logo.png" alt="Logo" class="logo-image" style="width: 120px;">
                </a>
                <span id="system-title" class="system-title">SISTEMA INCES</span>
                <div style="width:100px;"></div>
            </div>
        </nav>
    </header>

    <main>
        <div class="container" style="max-width: 400px;">
            <div class="card card-custom shadow-lg animate__animated animate__fadeInDown">
                <div class="card-header card-header-custom">
                    <?php if(!isset($_SESSION['preguntas_verificadas'])): ?>
                        Verificación de Seguridad
                    <?php else: ?>
                        Restablecer Contraseña
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                    <?php endif; ?>
                    
                    <?php if(!isset($_SESSION['preguntas_verificadas'])): ?>
                        <!-- Formulario de preguntas de seguridad -->
                        <form method="post" novalidate>
                            <div class="mb-3">
                                <label for="respuesta_1" class="form-label"><?= htmlspecialchars($user['pregunta_seguridad_1']) ?></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                                    <input type="text" class="form-control" id="respuesta_1" name="respuesta_1" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="respuesta_2" class="form-label"><?= htmlspecialchars($user['pregunta_seguridad_2']) ?></label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-shield-lock-fill"></i></span>
                                    <input type="text" class="form-control" id="respuesta_2" name="respuesta_2" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 btn-custom">Verificar Identidad</button>
                        </form>
                    <?php else: ?>
                        <!-- Formulario de cambio de contraseña -->
                        <form method="post" novalidate>
                            <div class="mb-3">
                                <label for="password" class="form-label">Nueva Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" class="form-control" id="password" name="password" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="password_confirm" class="form-label">Confirmar Contraseña</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                    <input type="password" class="form-control" id="password_confirm" name="password_confirm" required>
                                </div>
                            </div>
                            <button type="submit" class="btn btn-primary w-100 btn-custom">Restablecer Contraseña</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <footer>
        <div class="container text-center">
            <p class="mb-0">&copy; <?= date('Y') ?> Sistema INCES. Todos los derechos reservados.</p>
        </div>
    </footer>

    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Preloader y validación
        window.addEventListener('load', function(){
            document.getElementById('preloader').style.display = 'none';
            
            // Aplicar el efecto de gradiente al título del sistema
            applyGradientEffect();
            
            <?php if(isset($success) && $success): ?>
            // Mostrar animación de éxito
            const successAnimation = document.getElementById('success-animation');
            successAnimation.classList.add('show');
            
            // Redirigir después de mostrar la animación
            setTimeout(function() {
                window.location.href = 'inces_sistema/views/login.php';
            }, 3500); // Redirigir después de 3.5 segundos
            <?php endif; ?>
        });
        
        // Función para aplicar efecto de gradiente animado al título
        function applyGradientEffect() {
            const element = document.getElementById('system-title');
            
            if (!element) return;
            
            // Crear un span para contener el texto con el efecto
            const textContent = element.textContent;
            element.innerHTML = '';
            
            const gradientSpan = document.createElement('span');
            gradientSpan.className = 'animated-gradient-text';
            gradientSpan.textContent = textContent;
            
            // Aplicar estilos inline para el gradiente
            const colors = ["#3AB7B0", "#0A2946", "#3AB7B0", "#0A2946", "#3AB7B0"];
            const animationSpeed = 6; // segundos
            
            gradientSpan.style.backgroundImage = `linear-gradient(to right, ${colors.join(", ")})`;
            gradientSpan.style.animationDuration = `${animationSpeed}s`;
            
            element.appendChild(gradientSpan);
        }
        
        (function () {
            'use strict'
            const forms = document.querySelectorAll('form')
            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }
                    form.classList.add('was-validated')
                }, false)
            })
        })();
    </script>
</body>
</html>
</qodoArtifact>