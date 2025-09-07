<?php
// registroController.php
// Controlador para gestionar el registro público de usuarios

require_once __DIR__ . '/../models/Usuario.php';

class RegistroController
{
    /**
     * Registrar un nuevo usuario desde el formulario público
     * @param array $data Datos del formulario
     * @return array Resultado de la operación
     */
    public function registrar(array $data)
    {
        // Registrar los datos recibidos para depuración
        error_log("Datos recibidos en registroController->registrar: " . print_r($data, true));
        
        // Validar los datos
        $validacion = $this->validarDatos($data);
        if (!$validacion['success']) {
            return $validacion;
        }


        try {
            $usuarioModel = new Usuario();
            
            // Asignar tipo "Auxiliar" por defecto para registros públicos
            $tipo_usuario = "Auxiliar";
            
            // Formatear los datos para que coincidan con lo que espera el modelo
            $datosUsuario = [
                'nombre_usuario' => $data['username'],
                'contrasena' => $data['password'],
                'tipo_usuario' => $tipo_usuario,
                'correo_electronico' => $data['email'],
                'pregunta_seguridad_1' => $data['pregunta_seguridad_1'],
                'respuesta_seguridad_1' => $data['respuesta_seguridad_1'],
                'pregunta_seguridad_2' => $data['pregunta_seguridad_2'],
                'respuesta_seguridad_2' => $data['respuesta_seguridad_2']
            ];
            
            $resultado = $usuarioModel->registrar($datosUsuario);

            return $resultado;
        } catch (Exception $e) {
            error_log("Error al registrar el usuario: " . $e->getMessage());
            return [
                'success' => false,
                'mensaje' => "Error al registrar el usuario: " . $e->getMessage()
            ];
        }
    }

    /**
     * Validar los datos del formulario
     * @param array $data Datos del formulario
     * @return array Resultado de la validación
     */
    private function validarDatos($data)
    {
        // Verificar campos requeridos
        $camposRequeridos = [
            'username' => 'Nombre de usuario',
            'password' => 'Contraseña',
            'email' => 'Correo electrónico',
            'pregunta_seguridad_1' => 'Primera pregunta de seguridad',
            'respuesta_seguridad_1' => 'Respuesta a la primera pregunta de seguridad',
            'pregunta_seguridad_2' => 'Segunda pregunta de seguridad',
            'respuesta_seguridad_2' => 'Respuesta a la segunda pregunta de seguridad'
        ];
        
        $camposFaltantes = [];
        
        foreach ($camposRequeridos as $campo => $nombre) {
            if (!isset($data[$campo]) || trim($data[$campo]) === '') {
                $camposFaltantes[] = $nombre;
            }
        }
        
        if (!empty($camposFaltantes)) {
            error_log("Campos faltantes en validarDatos: " . implode(', ', $camposFaltantes));
            error_log("Datos recibidos: " . print_r($data, true));
            
            return [
                'success' => false,
                'mensaje' => "Los siguientes campos son requeridos: " . implode(', ', $camposFaltantes)
            ];
        }

        // Validar formato de correo electrónico
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'mensaje' => "El formato del correo electrónico no es válido."
            ];
        }

        // Validar longitud de contraseña
        if (strlen($data['password']) < 6) {
            return [
                'success' => false,
                'mensaje' => "La contraseña debe tener al menos 6 caracteres."
            ];
        }

        return ['success' => true];
    }
}
