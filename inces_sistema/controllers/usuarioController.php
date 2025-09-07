<?php
// usuarioController.php
// Controlador para gestionar las acciones de los usuarios

require_once __DIR__ . '/../includes/verificar_sesion.php';
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController
{
    private function verificarAccesoAdmin()
    {
        if ($_SESSION['tipo_usuario'] !== 'Administrador') {
            header("Location: ../views/dashboard.php?error=Acceso denegado");
            exit();
        }
    }

    // Listar usuarios
    public function listar()
    {
        try {
            $this->verificarAccesoAdmin();
            $usuarioModel = new Usuario();
            $usuarios = $usuarioModel->listar();
            return [
                'success' => true,
                'mensaje' => "Usuarios listados exitosamente.",
                'data' => $usuarios
            ];
        } catch (Exception $e) {
            error_log("Error al listar los usuarios: " . $e->getMessage());
            return [
                'success' => false,
                'mensaje' => "Error al obtener la lista de usuarios."
            ];
        }
    }

    // Validar datos requeridos
    private function validarDatos($data, $esEdicion = false)
    {
        // En una edición, no requerimos la contraseña
        if ($esEdicion) {
            if (empty($data['nombre_usuario']) ||
                empty($data['tipo_usuario']) ||
                empty($data['correo_electronico'])) {
                return [
                'success' => false,
                    'mensaje' => "El nombre de usuario, tipo de usuario y correo electrónico son requeridos."
             ];
        }
            } else {
            // Para nuevo registro, requerimos todos los campos
            if (empty($data['nombre_usuario']) ||
                empty($data['password']) ||
                empty($data['tipo_usuario']) ||
                empty($data['correo_electronico']) ||
                empty($data['respuesta_seguridad_1']) ||
                empty($data['respuesta_seguridad_2'])) {
                return [
                    'success' => false,
                    'mensaje' => "Todos los campos son requeridos para un nuevo registro."
                ];
            }
        }
        return ['success' => true];
    }

    public function registrar(array $data)
    {
        $this->verificarAccesoAdmin();
        
        // Validar los datos
        $validacion = $this->validarDatos($data);
        if (!$validacion['success']) {
            return $validacion;
        }

        // Mapear valores recibidos a los correctos
        if ($data['tipo_usuario'] === 'admin') {
            $data['tipo_usuario'] = 'Administrador';
        } elseif ($data['tipo_usuario'] === 'auxiliar') {
            $data['tipo_usuario'] = 'Auxiliar';
        }
        
        // Corregir valores permitidos
        if (!in_array($data['tipo_usuario'], ["Administrador", "Auxiliar"])) {
            return [
                'success' => false,
                'mensaje' => "El tipo de usuario no es válido."
            ];
        }

        // Crear el usuario, si hay un error, capturarlo
        try {
            $usuarioModel = new Usuario();
            
            // Verificar que todos los campos requeridos estén presentes
            if (empty($data['nombre_usuario']) || empty($data['correo_electronico'])) {
                return [
                    'success' => false,
                    'mensaje' => "El nombre de usuario y correo electrónico son obligatorios."
                ];
            }
            
            $resultado = $usuarioModel->registrar(
                $data['nombre_usuario'],
                $data['password'],
                $data['tipo_usuario'], // Ahora usa el valor correcto
                $data['correo_electronico'],
                trim($data['pregunta_seguridad_1']),
                trim($data['respuesta_seguridad_1']),
                trim($data['pregunta_seguridad_2']),
                trim($data['respuesta_seguridad_2'])
            );

            if ($resultado['success']) {
                return [
                    'success' => true,
                    'mensaje' => "Usuario registrado exitosamente."
                ];
                $_SESSION['success'] = "Usuario registrado exitosamente.";
                header('Location: ../views/usuario/listar.php');
                exit();
            } else {
                return [
                    'success' => false,
                    'mensaje' => $resultado['mensaje']
                ];
                $_SESSION['error'] = $resultado['mensaje'];
                header('Location: ../views/usuario/registrar.php');
                exit();
            }
        } catch (Exception $e) {
            error_log("Error al registrar el usuario: " . $e->getMessage());
            return [
                'success' => false,
                'mensaje' => "Error al registrar el usuario."
            ];
            $_SESSION['error'] = "Error al registrar el usuario.";
            header('Location: ../views/usuario/registrar.php');
            exit();
        }
    }

    // Obtener un usuario por ID
    public function obtener($id)
    {
        $this->verificarAccesoAdmin();
        
        if (empty($id) || !is_numeric($id)) {
            return [
                'success' => false,
                'mensaje' => "ID inválido."
            ];
        }

        try {
            $usuarioModel = new Usuario();
            $usuario = $usuarioModel->obtener($id);
            if ($usuario) {
                return [
                    'success' => true,
                    'mensaje' => "Usuario obtenido exitosamente.",
                    'data' => $usuario
                ];
            } else {
            return [
                'success' => false,
                    'mensaje' => "Usuario no encontrado."
            ];
        }
        } catch (Exception $e) {
            error_log("Error al obtener el usuario: " . $e->getMessage());
            return [
                'success' => false,
                'mensaje' => "Error al obtener el usuario."
            ];
    }
}

    // Editar usuario
    public function editar($id, $data)
    {
        $this->verificarAccesoAdmin();
        
        if (empty($id) || !is_numeric($id)) {
            return [
                'success' => false,
                'mensaje' => "ID inválido."
            ];
        }

        // Validar datos requeridos, indicando que es una edición
        $validacion = $this->validarDatos($data, true);
        if (!$validacion['success']) {
            return $validacion;
        }

        // Normalizar el tipo de usuario
        $tipo_usuario = $data['tipo_usuario'];
        if ($tipo_usuario === 'admin') {
            $tipo_usuario = 'Administrador';
        } elseif ($tipo_usuario === 'auxiliar') {
            $tipo_usuario = 'Auxiliar';
        }

        // Validar tipo de usuario normalizado
        if (!in_array($tipo_usuario, ["Administrador", "Auxiliar"])) {
            return [
                'success' => false,
                'mensaje' => "El tipo de usuario no es válido."
            ];
        }

        try {
            $usuarioModel = new Usuario();
            
            // Si no se proporciona contraseña, obtener la actual
            if (empty($data['password'])) {
                $usuario_actual = $usuarioModel->obtener($id);
                $data['password'] = $usuario_actual['contrasena'];
            }

            $resultado = $usuarioModel->editar(
                $id,
                $data['nombre_usuario'],
                $data['password'],
                $tipo_usuario,
                $data['correo_electronico'],
                $data['pregunta_seguridad_1'] ?? '',
                $data['respuesta_seguridad_1'] ?? '',
                $data['pregunta_seguridad_2'] ?? '',
                $data['respuesta_seguridad_2'] ?? ''
            );

            return $resultado['success']
                ? ['success' => true, 'mensaje' => "Usuario actualizado exitosamente."]
                : ['success' => false, 'mensaje' => $resultado['mensaje']];

        } catch (Exception $e) {
            error_log("Error al editar el usuario: " . $e->getMessage());
            return [
                'success' => false,
                'mensaje' => "Error al editar el usuario."
            ];
        }
    }

    // Eliminar usuario
    public function eliminar($id)
    {
        $this->verificarAccesoAdmin();
        
        if (empty($id) || !is_numeric($id)) {
            return [
                'success' => false,
                'mensaje' => "ID inválido."
            ];
        }

        try {
            $usuarioModel = new Usuario();
            if ($usuarioModel->eliminar($id)) {
                return [
                    'success' => true,
                    'mensaje' => "Usuario eliminado exitosamente."
                ];
            } else {
                return [
                    'success' => false,
                    'mensaje' => "No se pudo eliminar el usuario."
                ];
            }
        } catch (Exception $e) {
            error_log("Error al eliminar el usuario: " . $e->getMessage());
            return [
                'success' => false,
                'mensaje' => "Error al eliminar el usuario."
            ];
        }
    }
}
