
<?php
// login.php
// Página de inicio de sesión con nuevo diseño

$page_title = "Iniciar sesión - Sistema INCES";

require_once '../config.php';
require_once '../models/Usuario.php'; // Asegúrate de que este archivo exista

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['usuario_id'])) {
    header('Location: ' . BASE_URL . 'views/dashboard.php');
    exit();
}

$error_message = '';
$registro_mensaje = '';
$registro_exitoso = false;

// Verificar si hay mensajes de registro
if (isset($_SESSION['registro_exitoso'])) {
    $registro_exitoso = $_SESSION['registro_exitoso'];
    $registro_mensaje = $_SESSION['mensaje'] ?? '';
    
    // Limpiar las variables de sesión
    unset($_SESSION['registro_exitoso']);
    unset($_SESSION['mensaje']);
}

// Verificar si hay errores de registro
if (isset($_SESSION['registro_error'])) {
    $registro_mensaje = $_SESSION['mensaje'] ?? '';
    
    // Limpiar las variables de sesión
    unset($_SESSION['registro_error']);
    unset($_SESSION['mensaje']);
}

// Verificar si hay errores de autenticación con Google
if (isset($_SESSION['error_message'])) {
    $error_message = $_SESSION['error_message'];
    unset($_SESSION['error_message']);
}

require_once '../controllers/loginController.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
       
    $loginController = new LoginController();
    $resultado = $loginController->login($username, $password);

    if ($resultado['success']) {
        header('Location: ' . $resultado['data']['redirect']);
        exit();
    } else {
        $error_message = $resultado['mensaje'];
    }
}

// Configuración para Google OAuth
$google_client_id = 'TU_CLIENT_ID_AQUI';
$google_client_secret = 'TU_CLIENT_SECRET_AQUI';
$google_redirect_uri = BASE_URL . 'views/google_callback.php'; // Crearemos este archivo

// Crear URL para el botón de inicio de sesión con Google
$google_login_url = 'https://accounts.google.com/o/oauth2/v2/auth?scope=' . urlencode('email profile') . 
                    '&access_type=online' .
                    '&include_granted_scopes=true' .
                    '&response_type=code' .
                    '&state=state_parameter_passthrough_value' .
                    '&redirect_uri=' . urlencode($google_redirect_uri) .
                    '&client_id=' . $google_client_id;
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?></title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <!-- Boxicons para iconos -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <!-- Bootstrap para el modal -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Estilos personalizados -->
    <style>
        *{
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", sans-serif;
            text-decoration: none;
            list-style: none;
        }

        body{
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            background: linear-gradient(90deg, #e2e2e2, #c9d6ff);
        }
        
        .container{
            position: relative;
            width: 850px;
            height: 550px;
            background: #fff;
            margin: 20px;
            border-radius: 30px;
            box-shadow: 0 0 30px rgba(0, 0, 0, .2);
            overflow: hidden;
        }

        .container h1{
            font-size: 36px;
            margin: -10px 0;
        }

        .container p{
            font-size: 14.5px;
            margin: 15px 0;
        }

        form{ width: 100%; }

        .form-box{
            position: absolute;
            right: 0;
            width: 50%;
            height: 100%;
            background: #fff;
            display: flex;
            align-items: center;
            color: #333;
            text-align: center;
            padding: 40px;
            z-index: 1;
            transition: .6s ease-in-out 1.2s, visibility 0s 1s;
        }

        .container.active .form-box{ right: 50%; }

        .form-box.register{ visibility: hidden; }
        .container.active .form-box.register{ visibility: visible; }

        .input-box{
            position: relative;
            margin: 30px 0;
        }

        .input-box input{
            width: 100%;
            padding: 13px 50px 13px 20px;
            background: #eee;
            border-radius: 8px;
            border: none;
            outline: none;
            font-size: 16px;
            color: #333;
            font-weight: 500;
        }

        .input-box input::placeholder{
            color: #888;
            font-weight: 400;
        }
        
        .input-box i{
            position: absolute;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
        }

        .forgot-link{ margin: -15px 0 15px; }
        .forgot-link a{
            font-size: 14.5px;
            color: #333;
        }

        .btn{
            width: 100%;
            height: 48px;
            background: #7494ec;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, .1);
            border: none;
            cursor: pointer;
            font-size: 16px;
            color: #fff;
            font-weight: 600;
        }

        .social-icons{
            display: flex;
            justify-content: center;
        }

        .social-icons a{
            display: inline-flex;
            padding: 10px;
            border: 2px solid #ccc;
            border-radius: 8px;
            font-size: 24px;
            color: #333;
            margin: 0 8px;
        }

        .toggle-box{
            position: absolute;
            width: 100%;
            height: 100%;
        }

        .toggle-box::before{
            content: '';
            position: absolute;
            left: -250%;
            width: 300%;
            height: 100%;
            background: #7494ec;
            border-radius: 150px;
            z-index: 2;
            transition: 1.8s ease-in-out;
        }

        .container.active .toggle-box::before{ left: 50%; }

        .toggle-panel{
            position: absolute;
            width: 50%;
            height: 100%;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 0 20px;
            z-index: 2;
            transition: .6s ease-in-out;
        }

        .toggle-panel.toggle-left{ 
            left: 0;
            transition-delay: 1.2s; 
        }
        .container.active .toggle-panel.toggle-left{
            left: -50%;
            transition-delay: .6s;
        }

        .toggle-panel.toggle-right{ 
            right: -50%;
            transition-delay: .6s;
        }
        .container.active .toggle-panel.toggle-right{
            right: 0;
            transition-delay: 1.2s;
        }

        .toggle-panel p{ margin-bottom: 20px; }

        .toggle-panel .btn{
            width: 160px;
            height: 46px;
            background: transparent;
            border: 2px solid #fff;
            box-shadow: none;
        }

        /* Estilos para mensajes de error */
        .alert {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 8px;
            color: #721c24;
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
        }

        /* Estilos para el modal de recuperación */
        .modal-content {
            border-radius: 1rem;
            box-shadow: 0 8px 16px rgba(0,0,0,0.25);
            border: none;
        }
        .modal-header {
            background: linear-gradient(45deg, #7494ec, #5a73c7);
            color: #ffffff;
            border-top-left-radius: 1rem;
            border-top-right-radius: 1rem;
        }
        .modal-body {
            background-color: #fefefe;
            padding: 2rem;
        }
        .form-control {
            border-radius: 8px;
            padding: 10px 15px;
            margin-bottom: 15px;
        }
        
        /* Tooltip personalizado */
        .tooltip-text {
            visibility: hidden;
            width: 200px;
            background-color: #555;
            color: #fff;
            text-align: center;
            border-radius: 6px;
            padding: 5px;
            position: absolute;
            z-index: 1000;
            bottom: 125%;
            right: -20px;
            opacity: 0;
            transition: opacity 0.3s;
        }
        
        .input-box i:hover + .tooltip-text {
            visibility: visible;
            opacity: 1;
        }
        
        /* Animación de palomita verde para registro exitoso */
        .success-checkmark {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            flex-direction: column;
        }

        .checkmark-circle {
            width: 120px;
            height: 120px;
            position: relative;
            display: inline-block;
            vertical-align: top;
            margin-bottom: 20px;
        }

        .checkmark-circle .background {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: #4CAF50;
            position: absolute;
        }

        .checkmark-circle .checkmark {
            border-radius: 5px;
        }

        .checkmark-circle .checkmark.draw:after {
            animation-delay: 100ms;
            animation-duration: 1s;
            animation-timing-function: ease;
            animation-name: checkmark;
            transform: scaleX(-1) rotate(135deg);
            animation-fill-mode: forwards;
        }

        .checkmark-circle .checkmark:after {
            opacity: 0;
            height: 60px;
            width: 30px;
            transform-origin: left top;
            border-right: 8px solid white;
            border-top: 8px solid white;
            content: '';
            left: 30px;
            top: 60px;
            position: absolute;
        }

        @keyframes checkmark {
            0% {
                height: 0;
                width: 0;
                opacity: 1;
            }
            20% {
                height: 0;
                width: 30px;
                opacity: 1;
            }
            40% {
                height: 60px;
                width: 30px;
                opacity: 1;
            }
            100% {
                height: 60px;
                width: 30px;
                opacity: 1;
            }
        }

        .success-message {
            color: white;
            font-size: 24px;
            font-weight: bold;
            text-align: center;
        }

        /* Footer */
        .login-footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            padding: 10px;
            background-color: rgba(255, 255, 255, 0.7);
            color: #333;
        }

        @media screen and (max-width: 650px){
            .container{ height: calc(100vh - 40px); }

            .form-box{
                bottom: 0;
                width: 100%;
                height: 70%;
            }

            .container.active .form-box{
                right: 0;
                bottom: 30%;
            }

            .toggle-box::before{
                left: 0;
                top: -270%;
                width: 100%;
                height: 300%;
                border-radius: 20vw;
            }

            .container.active .toggle-box::before{
                left: 0;
                top: 70%;
            }

            .container.active .toggle-panel.toggle-left{
                left: 0;
                top: -30%;
            }

            .toggle-panel{ 
                width: 100%;
                height: 30%;
            }
            .toggle-panel.toggle-left{ top: 0; }
            .toggle-panel.toggle-right{
                right: 0;
                bottom: -30%;
            }

            .container.active .toggle-panel.toggle-right{ bottom: 0; }
        }

        @media screen and (max-width: 400px){
            .form-box { padding: 20px; }

            .toggle-panel h1{font-size: 30px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="form-box login">
            <form method="post" novalidate>
                <h1>Iniciar Sesión</h1>
                
                <?php if (!empty($error_message)): ?>
                    <div class="alert" style="margin-top: 15px;"><?= htmlspecialchars($error_message) ?></div>
                <?php endif; ?>
                
                <div class="input-box">
                    <input type="text" name="username" placeholder="Usuario" required value="<?= htmlspecialchars($username ?? '') ?>">
                    <i class='bx bxs-user'></i>
                </div>
                <div class="input-box">
                    <input type="password" name="password" placeholder="Contraseña" required>
                    <i class='bx bxs-lock-alt'></i>
                </div>
                <div class="forgot-link">
                    <a href="#" data-bs-toggle="modal" data-bs-target="#modalRecuperar">¿Olvidaste tu contraseña?</a>
                </div>
                <button type="submit" class="btn">Iniciar Sesión</button>
                <p>o inicia sesión con Google</p>
                <div class="social-icons">
                    <a href="<?= htmlspecialchars($google_login_url) ?>">
                        <i class='bx bxl-google'></i>
                    </a>
                </div>
            </form>
        </div>

        <div class="form-box register">
            <form id="registroForm" novalidate>
                <h1>Registro</h1>
                <div id="registro-error" class="alert" style="margin-top: 15px; display: none;"></div>
                
                <div class="input-box">
                    <input type="text" name="username" placeholder="Usuario" required>
                    <i class='bx bxs-user'></i>
                </div>
                <div class="input-box">
                    <input type="email" name="email" placeholder="Correo" required>
                    <i class='bx bxs-envelope'></i>
                </div>
                <div class="input-box">
                    <input type="password" name="password" placeholder="Contraseña" required>
                    <i class='bx bxs-lock-alt'></i>
                    <span class="tooltip-text">Mínimo 8 caracteres</span>
                </div>
                <button type="button" id="continuar-registro" class="btn">Continuar</button>
                <p>o regístrate con Google</p>
                <div class="social-icons">
                    <a href="<?= htmlspecialchars($google_login_url) ?>">
                        <i class='bx bxl-google'></i>
                    </a>
                </div>
            </form>
        </div>

        <div class="toggle-box">
            <div class="toggle-panel toggle-left">
                <h1>¡Bienvenido al Sistema INCES!</h1>
                <p style="max-width: 280px; margin-left: auto; margin-right: auto;">Regístrate para acceder a todas las funciones del sistema</p>
                <button class="btn register-btn">Registrarse</button>
            </div>

            <div class="toggle-panel toggle-right">
                <h1>¡Bienvenido de nuevo!</h1>
                <p style="max-width: 280px; margin-left: auto; margin-right: auto;">¿Ya tienes una cuenta?</p>
                <button class="btn login-btn">Iniciar Sesión</button>
            </div>
        </div>
    </div>

    <!-- Modal para recuperación de contraseña -->
    <div class="modal fade" id="modalRecuperar" tabindex="-1" aria-labelledby="modalRecuperarLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 id="modalRecuperarLabel" class="modal-title">Recuperar Contraseña</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body">
            <form id="formRecuperar">
              <div class="mb-3">
                <label for="emailRecuperar" class="form-label">Ingresa tu correo electrónico</label>
                <input type="email" class="form-control" id="emailRecuperar" required>
                <div class="invalid-feedback">
                  Por favor ingresa un correo válido.
                </div>
              </div>
              <button type="submit" class="btn">Enviar</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal para preguntas de seguridad -->
    <div class="modal fade" id="modalSeguridad" tabindex="-1" aria-labelledby="modalSeguridadLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 id="modalSeguridadLabel" class="modal-title">Preguntas de Seguridad</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body">
            <p>Por último, completa estas preguntas de seguridad:</p>
            <form id="formSeguridad">
              <div class="mb-3">
                <label for="respuesta_seguridad_1" class="form-label">¿Cuál es tu color favorito?</label>
                <div class="position-relative">
                  <input type="text" class="form-control" id="respuesta_seguridad_1" name="respuesta_seguridad_1" required>
                  <i class='bx bxs-help-circle position-absolute' style="right: 10px; top: 50%; transform: translateY(-50%);"></i>
                  <span class="tooltip-text">Son preguntas de seguridad necesarias para identificar que eres tú más adelante</span>
                </div>
              </div>
              <div class="mb-3">
                <label for="respuesta_seguridad_2" class="form-label">¿Cuál es tu animal favorito?</label>
                <div class="position-relative">
                  <input type="text" class="form-control" id="respuesta_seguridad_2" name="respuesta_seguridad_2" required>
                  <i class='bx bxs-help-circle position-absolute' style="right: 10px; top: 50%; transform: translateY(-50%);"></i>
                  <span class="tooltip-text">Son preguntas de seguridad necesarias para identificar que eres tú más adelante</span>
                </div>
              </div>
              <button type="button" id="completar-registro" class="btn">Completar Registro</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Mostrar mensaje de registro si existe -->
    <?php if (!empty($registro_mensaje)): ?>
    <div id="mensajeRegistro" class="modal fade" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title"><?= $registro_exitoso ? 'Registro Exitoso' : 'Error de Registro' ?></h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
          </div>
          <div class="modal-body" style="word-break: break-word; overflow-wrap: break-word;">
            <p><?= htmlspecialchars($registro_mensaje) ?></p>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn" data-bs-dismiss="modal">Cerrar</button>
          </div>
        </div>
      </div>
    </div>
    <?php endif; ?>

    <!-- Footer -->
    <footer class="login-footer">
        <p class="mb-0">© 2025 Sistema INCES. Todos los derechos reservados.</p>
    </footer>

    <!-- Animación de palomita verde para registro exitoso -->
    <div class="success-checkmark">
        <div class="checkmark-circle">
            <div class="background"></div>
            <div class="checkmark draw"></div>
        </div>
        <div class="success-message">¡Registro Exitoso!</div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.3/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Animación para cambiar entre login y registro
        const container = document.querySelector('.container');
        const registerBtn = document.querySelector('.register-btn');
        const loginBtn = document.querySelector('.login-btn');

        registerBtn.addEventListener('click', () => {
            container.classList.add('active');
        });

        loginBtn.addEventListener('click', () => {
            container.classList.remove('active');
        });

        // Listener para el formulario de recuperación de contraseña
        $("#formRecuperar").on("submit", function(event) {
            event.preventDefault();
            var email = $("#emailRecuperar").val();
            $.ajax({
                url: "../controllers/recoveryController.php",
                type: "POST",
                data: { email: email },
                success: function(response) {
                    $("#modalRecuperar .modal-body").html(response);
                },
                error: function() {
                    alert("Error al procesar la solicitud.");
                }
            });
        });

        // Listener para el botón continuar del registro
        $("#continuar-registro").on("click", function() {
            // Validar campos principaless
            var username = $("#registroForm input[name='username']").val();
            var email = $("#registroForm input[name='email']").val();
            var password = $("#registroForm input[name='password']").val();
            
            console.log("Valores del formulario:", username, email, password);
            
            // Validación básica
            if (!username || !email || !password) {
                $("#registro-error").text("Por favor completa todos los campos").show();
                return;
            }
            
            // Validar formato de email
            var emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                $("#registro-error").text("Por favor ingresa un correo electrónico válido").show();
                return;
            }
            
            // Validar longitud de contraseña
            if (password.length < 8) {
                $("#registro-error").text("La contraseña debe tener al menos 8 caracteres").show();
                return;
            }
            
            // Si todo está bien, mostrar el modal de preguntas de seguridad
            $("#registro-error").hide();
            var modalSeguridad = new bootstrap.Modal(document.getElementById('modalSeguridad'));
            modalSeguridad.show();
        });
        
        // Listener para el botón completar registro
        $("#completar-registro").on("click", function() {
            // Validar preguntas de seguridad
            var respuesta1 = $("#respuesta_seguridad_1").val();
            var respuesta2 = $("#respuesta_seguridad_2").val();
            
            if (!respuesta1 || !respuesta2) {
                alert("Por favor completa ambas preguntas de seguridad");
                return;
            }
            
            // Recopilar todos los datos
            var formData = {
                username: $("#registroForm input[name='username']").val(),
                email: $("#registroForm input[name='email']").val(),
                password: $("#registroForm input[name='password']").val(),
                pregunta_seguridad_1: "¿Cuál es tu color favorito?", // Añadir la pregunta de seguridad 1
                respuesta_seguridad_1: respuesta1,
                pregunta_seguridad_2: "¿Cuál es tu animal favorito?", // Añadir la pregunta de seguridad 2
                respuesta_seguridad_2: respuesta2
            };
            
            console.log("Datos a enviar:", formData); // Para depuración
            
            // Enviar formulario mediante AJAX
            $.ajax({
                url: "../controllers/procesar_registro.php",
                type: "POST",
                data: formData,
                dataType: "json",
                success: function(response) {
                    // Cerrar el modal de preguntas de seguridad
                    var modalSeguridad = bootstrap.Modal.getInstance(document.getElementById('modalSeguridad'));
                    modalSeguridad.hide();
                    
                    if (response.success) {
                        // Mostrar animación de palomita verde
                        $(".success-checkmark").css("display", "flex");
                        
                        // Limpiar el formulario
                        $("#registroForm")[0].reset();
                        $("#formSeguridad")[0].reset();
                        
                        // Esperar 2 segundos y luego redirigir al login
                        setTimeout(function() {
                            $(".success-checkmark").css("display", "none");
                            container.classList.remove('active');
                        }, 2000);
                    } else {
                        // Mostrar mensaje de error
                        $("#registro-error").text(response.mensaje).show();
                    }
                },
                error: function(xhr, status, error) {
                    // Cerrar el modal de preguntas de seguridad
                    var modalSeguridad = bootstrap.Modal.getInstance(document.getElementById('modalSeguridad'));
                    modalSeguridad.hide();
                    
                    console.error("Error en la solicitud AJAX:", xhr.responseText);
                    $("#registro-error").text("Error al procesar la solicitud: " + error).show();
                }
            });
        });

        // Validación del formulario de login
        $("form[method='post']").on("submit", function(event) {
            var username = $("input[name='username']").val();
            var password = $("input[name='password']").val();
            
            if (!username || !password) {
                event.preventDefault();
                
                // Crear mensaje de error si no existe
                if ($(".alert").length === 0) {
                    $(this).find("h1").after('<div class="alert" style="margin-top: 15px;">Por favor completa todos los campos</div>');
                } else {
                    $(".alert").text("Por favor completa todos los campos").show();
                }
                
                return false;
            }
        });

        // Mostrar modal de mensaje de registro si existe
        <?php if (!empty($registro_mensaje)): ?>
        $(document).ready(function() {
            var mensajeRegistro = new bootstrap.Modal(document.getElementById('mensajeRegistro'));
            mensajeRegistro.show();
        });
        <?php endif; ?>
    </script>
</body>
</html>
</qodoArtifact>
