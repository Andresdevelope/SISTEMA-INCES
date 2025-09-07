<?php
// loginController.php
// Controlador para gestionar el inicio de sesión de los usuarios

require_once __DIR__ . '/../models/Usuario.php';

class LoginController
{
    public function login($username, $password)
    {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }

        // Validar entradas
        if (empty($username) || empty($password)) {
            return $this->respuestaJson(false, "Nombre de usuario y contraseña son requeridos.");
        }

        try {
            $usuarioModel = new Usuario();
            $usuario = $usuarioModel->obtenerPorNombreUsuario($username);

            if ($usuario && password_verify($password, $usuario['contrasena'])) {
                // Verificar estructura de los datos del usuario
                if (!isset($usuario['tipo_usuario'])) {
                    return $this->respuestaJson(false, "Error en la configuración del usuario.");
                }

                // Asignar valores de sesión
                $_SESSION['usuario_id'] = $usuario['id_usuario'];
                $_SESSION['nombre_usuario'] = $usuario['nombre_usuario'];
                $_SESSION['tipo_usuario'] = $usuario['tipo_usuario']; // Debe ser 'Administrador' o 'Auxiliar'

                // Verificar asignación correcta
                error_log("Tipo de usuario en sesión: " . $_SESSION['tipo_usuario']);

                return [
                    'success' => true,
                    'mensaje' => 'Login exitoso.',
                    'data' => ['redirect' => '../views/dashboard.php']
                ];
            } else {
                return [
                    'success' => false,
                    'mensaje' => 'Nombre de usuario o contraseña incorrectos.'
                ];
            }
        } catch (Exception $e) {
            error_log("Error en login: " . $e->getMessage());
            return $this->respuestaJson(false, "Error de servidor. Por favor, inténtelo más tarde.");
        }
    }

    private function respuestaJson($success, $mensaje, $data = [])
    {
        header('Content-Type: application/json');
        echo json_encode([
            'success' => $success,
            'mensaje' => $mensaje,
            'data' => $data
        ]);
        exit();
    }
}