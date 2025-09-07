<?php
// Instructor.php
// Modelo para gestionar los instructores
require_once __DIR__ . '/Database.php'; // Asegurarse de incluir la clase Database

class Instructor
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection(); // Obtener la conexión a la base de datos
    }

    // Método para registrar un nuevo instructor
    public function registrar($tipo_identificacion, $identificacion, $nombres, $apellidos, $correo, $telefono, $fecha_nacimiento, $grado_instruccion)
    {
        $query = "INSERT INTO instructor (
                    tipo_identificacion, 
                    identificacion, 
                    nombres, 
                    apellidos, 
                    correo_electronico, 
                    telefono, 
                    fecha_nacimiento, 
                    grado_instruccion
                  ) VALUES (
                    :tipo_identificacion, 
                    :identificacion, 
                    :nombres, 
                    :apellidos, 
                    :correo, 
                    :telefono, 
                    :fecha_nacimiento, 
                    :grado_instruccion
                  )";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':tipo_identificacion', $tipo_identificacion);
        $stmt->bindParam(':identificacion', $identificacion);
        $stmt->bindParam(':nombres', $nombres);
        $stmt->bindParam(':apellidos', $apellidos);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':fecha_nacimiento', $fecha_nacimiento);
        $stmt->bindParam(':grado_instruccion', $grado_instruccion);

        if ($stmt->execute()) {
            $id_instructor = $this->db->lastInsertId();
            return ["success" => true, "mensaje" => "Instructor registrado exitosamente.", "id_instructor" => $id_instructor];
        } else {
            $errorInfo = $stmt->errorInfo();
            return ["success" => false, "mensaje" => "Error al registrar el instructor: " . $errorInfo[2]];
        }
    }

    // Método para listar todos los instructores con las formaciones que imparten
    public function listar()
    {
        $query = "SELECT i.*, GROUP_CONCAT(f.nombre_formacion SEPARATOR ', ') AS formaciones
                  FROM instructor i
                  LEFT JOIN instructor_formacion iform ON i.id_instructor = iform.id_instructor
                  LEFT JOIN formacion f ON iform.id_formacion = f.id_formacion
                  WHERE iform.id_formacion IS NOT NULL
                  GROUP BY i.id_instructor";
        $stmt = $this->db->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Método para obtener un instructor por ID
    
    public function obtener($id)
    {
        //aqui se obtiene id de formacion del instructor
        // ESTO ES UN ULTIMO CAMBIO. para mostrarlo en el campo de seleccion de formacion
        $query = "SELECT i.*, iform.id_formacion AS id_formacion_instructor FROM instructor i
                  LEFT JOIN instructor_formacion iform ON i.id_instructor = iform.id_instructor
                  WHERE i.id_instructor = :id";

        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($data) {
            return ["success" => true, "data" => $data];
        }
        return ["success" => false, "mensaje" => "Instructor no encontrado."];
    }

    // Método para editar un instructor
    public function editar($id, $tipo_identificacion, $identificacion, $nombres, $apellidos, $correo, $telefono, $fecha_nacimiento, $grado_instruccion)
    {
        $query = "UPDATE instructor SET 
                  tipo_identificacion = :tipo_identificacion, 
                  identificacion = :identificacion, 
                  nombres = :nombres, 
                  apellidos = :apellidos, 
                  correo_electronico = :correo, 
                  telefono = :telefono, 
                  fecha_nacimiento = :fecha_nacimiento, 
                  grado_instruccion = :grado_instruccion 
                  WHERE id_instructor = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':tipo_identificacion', $tipo_identificacion);
        $stmt->bindParam(':identificacion', $identificacion);
        $stmt->bindParam(':nombres', $nombres);
        $stmt->bindParam(':apellidos', $apellidos);
        $stmt->bindParam(':correo', $correo);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':fecha_nacimiento', $fecha_nacimiento);
        $stmt->bindParam(':grado_instruccion', $grado_instruccion);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            return ["success" => true, "mensaje" => "Instructor actualizado exitosamente."];
        } else {
            $errorInfo = $stmt->errorInfo();
            error_log("Error al editar el instructor: " . $errorInfo[2]);
            return ["success" => false, "mensaje" => "Error al editar el instructor."];
        }
    }

    // Método para eliminar un instructor
    public function eliminar($id)
    {
        $query = "DELETE FROM instructor WHERE id_instructor = :id";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }
}
?>
