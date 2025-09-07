<?php
// Usuario.php
// Clase para gestionar los usuarios

require_once 'Database.php';

class Usuario
{
    private $conn;
    private $table_name = "usuario";

    public $id_usuario;
    public $nombre_usuario;
    public $contrasena;
    public $tipo_usuario;
    public $correo_electronico;
    public $pregunta_seguridad_1;
    public $respuesta_seguridad_1;
    public $pregunta_seguridad_2;
    public $respuesta_seguridad_2;
    public $google_auth; // Propiedad para indicar si el usuario se autentica con Google


    public function __construct()
    {
        // Obtener la instancia de la conexión a la base de datos
        $database = Database::getInstance();
        $this->conn = $database->getConnection();
    }

    /**
     * Listar todos los usuarios.
     * @return array|false Lista de usuarios o false en caso de error.
     */
    public function listar()
    {
        try {
            $query = "SELECT * FROM " . $this->table_name;
            $stmt = $this->conn->prepare($query);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log("Error al listar los usuarios: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Valida el formato del nombre de usuario.
     * @param string $nombre_usuario El nombre de usuario a validar.
     * @return bool True si el formato es válido, false en caso contrario.
     */
    private function validarNombreUsuario($nombre_usuario)
    {
        // El nombre de usuario solo puede contener letras, números y guiones bajos
        return preg_match('/^[a-zA-Z0-9_]+$/', $nombre_usuario);
    }

    /**
     * Registra un nuevo usuario en el sistema.
     * @param string $nombre_usuario Nombre de usuario
     * @param string $contrasena Contraseña del usuario
     * @param string $tipo_usuario Tipo de usuario (Administrador, Auxiliar)
     * @param string $correo_electronico Correo electrónico del usuario
     * @param string $pregunta_seguridad_1 Primera pregunta de seguridad
     * @param string $respuesta_seguridad_1 Respuesta a la primera pregunta
     * @param string $pregunta_seguridad_2 Segunda pregunta de seguridad
     * @param string $respuesta_seguridad_2 Respuesta a la segunda pregunta
     * @param bool $google_auth Indica si el usuario usa autenticación de Google
     * @return array Resultado de la operación con claves 'success' y 'mensaje'.
     */
    public function registrar($nombre_usuario, $contrasena, $tipo_usuario, $correo_electronico, 
                             $pregunta_seguridad_1 = "", $respuesta_seguridad_1 = "", 
                             $pregunta_seguridad_2 = "", $respuesta_seguridad_2 = "", 
                             $google_auth = false)
    {
        // Registrar los parámetros recibidos para depuración
        error_log("Parámetros recibidos en Usuario->registrar: " . 
                 "nombre_usuario: " . ($nombre_usuario ?? 'no definido') . ", " . 
                 "correo_electronico: " . ($correo_electronico ?? 'no definido') . ", " . 
                 "tipo_usuario: " . ($tipo_usuario ?? 'no definido') . ", " . 
                 "google_auth: " . ($google_auth ? 'true' : 'false') . ", " .
                 "pregunta_seguridad_1: " . ($pregunta_seguridad_1 ?? 'no definido') . ", " . 
                 "pregunta_seguridad_2: " . ($pregunta_seguridad_2 ?? 'no definido'));
        
        try {
            // Validar datos básicos
            if (empty($nombre_usuario) || empty($correo_electronico)) {
                error_log("Error de validación: nombre_usuario o correo_electronico vacíos");
                return ['success' => false, 'mensaje' => 'El nombre de usuario y correo electrónico son obligatorios'];
            }
            
            // Si no es autenticación de Google, la contraseña es obligatoria
            if (!$google_auth && empty($contrasena)) {
                error_log("Error de validación: contraseña obligatoria para autenticación normal");
                return ['success' => false, 'mensaje' => 'La contraseña es obligatoria'];
            }
            
            // Validar formato del nombre de usuario
            if (!$this->validarNombreUsuario($nombre_usuario)) {
                error_log("Error de validación: formato de nombre_usuario inválido: " . $nombre_usuario);
                return ['success' => false, 'mensaje' => 'El nombre de usuario solo puede contener letras, números y guiones bajos'];
            }
            
            // Verificar si el correo electrónico ya existe
            $usuario_existente = $this->buscarPorEmail($correo_electronico);
            if ($usuario_existente) {
                error_log("Error de validación: correo_electronico ya registrado: " . $correo_electronico);
                return ["success" => false, "mensaje" => "El correo electrónico ya está registrado"];
            }
            
            // Verificar si el nombre de usuario ya existe
            $query_check = "SELECT COUNT(*) FROM " . $this->table_name . " WHERE nombre_usuario = :nombre_usuario";
            $stmt_check = $this->conn->prepare($query_check);
            $stmt_check->bindParam(':nombre_usuario', $nombre_usuario);
            $stmt_check->execute();
            
            if ($stmt_check->fetchColumn() > 0) {
                error_log("Error de validación: nombre_usuario ya en uso: " . $nombre_usuario);
                return ["success" => false, "mensaje" => "El nombre de usuario ya está en uso"];
            }
            
            // Preparar los datos para la inserción
            $nombre_usuario = htmlspecialchars(strip_tags($nombre_usuario));
            $correo_electronico = htmlspecialchars(strip_tags($correo_electronico));
            $tipo_usuario = $tipo_usuario ?? 'Auxiliar'; // Por defecto, usuario Auxiliar
            $google_auth_int = $google_auth ? 1 : 0;
            
            // Hashear la contraseña
            if ($google_auth) {
                $contrasenaHash = password_hash($contrasena ?? bin2hex(random_bytes(8)), PASSWORD_DEFAULT); // Contraseña aleatoria para cuentas Google
            } else {
                $contrasenaHash = password_hash($contrasena, PASSWORD_DEFAULT);
            }
            
            // Construir la consulta SQL
            $query = "INSERT INTO " . $this->table_name . " 
                      (nombre_usuario, contrasena, tipo_usuario, correo_electronico, 
                       pregunta_seguridad_1, respuesta_seguridad_1, 
                       pregunta_seguridad_2, respuesta_seguridad_2, 
                       google_auth) 
                      VALUES 
                      (:nombre_usuario, :contrasena, :tipo_usuario, :correo_electronico, 
                       :pregunta_seguridad_1, :respuesta_seguridad_1, 
                       :pregunta_seguridad_2, :respuesta_seguridad_2, 
                       :google_auth)";
            
            $stmt = $this->conn->prepare($query);
            
            // Vincular parámetros
            $stmt->bindParam(':nombre_usuario', $nombre_usuario);
            $stmt->bindParam(':contrasena', $contrasenaHash);
            $stmt->bindParam(':tipo_usuario', $tipo_usuario);
            $stmt->bindParam(':correo_electronico', $correo_electronico);
            $stmt->bindParam(':pregunta_seguridad_1', $pregunta_seguridad_1);
            $stmt->bindParam(':respuesta_seguridad_1', $respuesta_seguridad_1);
            $stmt->bindParam(':pregunta_seguridad_2', $pregunta_seguridad_2);
            $stmt->bindParam(':respuesta_seguridad_2', $respuesta_seguridad_2);
            $stmt->bindParam(':google_auth', $google_auth_int, PDO::PARAM_INT);
            
            if ($stmt->execute()) {
                $id_usuario = $this->conn->lastInsertId();
                error_log("Usuario registrado exitosamente con ID: " . $id_usuario);
                return ["success" => true, "mensaje" => "Usuario registrado exitosamente", "id" => $id_usuario];
            } else {
                $error = implode(" ", $stmt->errorInfo());
                error_log("Error al ejecutar la consulta de inserción: " . $error);
                return ["success" => false, "mensaje" => "Error al registrar el usuario", "error" => $error];
            }
        } catch (PDOException $e) {
            $mensaje_error = $e->getMessage();
            error_log("Excepción PDO en Usuario->registrar(): " . $mensaje_error);
            error_log("Traza: " . $e->getTraceAsString());
            return ["success" => false, "mensaje" => "Error de base de datos", "error_detalle" => $mensaje_error];
        } catch (Exception $e) {
            $mensaje_error = $e->getMessage();
            error_log("Excepción general en Usuario->registrar(): " . $mensaje_error);
            error_log("Traza: " . $e->getTraceAsString());
            return ["success" => false, "mensaje" => "Error inesperado", "error_detalle" => $mensaje_error];
        }
    }


    // Obtener usuario por nombre de usuario
    public function obtenerPorNombreUsuario($nombre_usuario)
    {
        try {
            $query = "SELECT * FROM " . $this->table_name . " WHERE nombre_usuario = :nombre_usuario";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':nombre_usuario', $nombre_usuario);
            $stmt->execute();
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            error_log("Error al obtener usuario por nombre de usuario: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Obtener un usuario por su ID.
     * @param int $id
     * @return array|false Detalles del usuario o false en caso de error.
     */
    public function obtener($id)
    {
        try {
            $query = "SELECT * FROM " . $this->table_name . " WHERE id_usuario = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetch();
        } catch (PDOException $e) {
            error_log("Error al obtener el usuario: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Busca un usuario por su dirección de correo electrónico.
     * @param string $email El correo electrónico a buscar.
     * @return array|false Los datos del usuario si se encuentra, o false si no existe.
     */
    public function buscarPorEmail($email)
    {
        try {
            $query = "SELECT * FROM " . $this->table_name . " WHERE correo_electronico = :email LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':email', $email);
            $stmt->execute();
            
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            return $result ? $result : false;
        } catch (PDOException $e) {
            error_log("Error en Usuario->buscarPorEmail(): " . $e->getMessage());
            return false;
        }
    }

    /**
     * Editar un usuario.
     * @param int $id
     * @param string $nombre_usuario
     * @param string $contrasena
     * @param string $tipo_usuario
     * @param string $correo_electronico
     * @return bool True en caso de éxito, false en caso de error.
     */
    public function editar($id, $nombre_usuario, $contrasena, $tipo_usuario, $correo_electronico,
                       $pregunta_seguridad_1, $respuesta_seguridad_1,
                       $pregunta_seguridad_2, $respuesta_seguridad_2)
{
    // Validar entrada
    if (empty($nombre_usuario) || empty($contrasena) || empty($tipo_usuario) || empty($correo_electronico)) {
        return ["success" => false, "mensaje" => "Todos los campos son obligatorios"];
    }

    try {
        $query = "UPDATE " . $this->table_name . " 
                  SET nombre_usuario = :nombre_usuario,
                      contrasena = :contrasena,
                      tipo_usuario = :tipo_usuario,
                      correo_electronico = :correo_electronico,
                      pregunta_seguridad_1 = :pregunta_seguridad_1,
                      respuesta_seguridad_1 = :respuesta_seguridad_1,
                      pregunta_seguridad_2 = :pregunta_seguridad_2,
                      respuesta_seguridad_2 = :respuesta_seguridad_2
                  WHERE id_usuario = :id";
        $stmt = $this->conn->prepare($query);
        $contrasenaHash = password_hash($contrasena, PASSWORD_DEFAULT);

        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':nombre_usuario', $nombre_usuario);
        $stmt->bindParam(':contrasena', $contrasenaHash);
        $stmt->bindParam(':tipo_usuario', $tipo_usuario);
        $stmt->bindParam(':correo_electronico', $correo_electronico);
        $stmt->bindParam(':pregunta_seguridad_1', $pregunta_seguridad_1);
        $stmt->bindParam(':respuesta_seguridad_1', $respuesta_seguridad_1);
        $stmt->bindParam(':pregunta_seguridad_2', $pregunta_seguridad_2);
        $stmt->bindParam(':respuesta_seguridad_2', $respuesta_seguridad_2);

        if ($stmt->execute()) {
            return ["success" => true, "mensaje" => "Usuario actualizado exitosamente"];
        } else {
            return ["success" => false, "mensaje" => "Error al actualizar el usuario"];
        }
    } catch (PDOException $e) {
        error_log("Error al editar el usuario: " . $e->getMessage());
        return ["success" => false, "mensaje" => "Error de servidor. Por favor, inténtelo más tarde."];
    }
}


    /**
     * Eliminar un usuario.
     * @param int $id
     * @return bool True en caso de éxito, false en caso de error.
     */
    public function eliminar($id)
    {
        try {
            $query = "DELETE FROM " . $this->table_name . " WHERE id_usuario = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            return $stmt->execute();
        } catch (PDOException $e) {
            error_log("Error al eliminar el usuario: " . $e->getMessage());
            return false;
        }
    }
}
