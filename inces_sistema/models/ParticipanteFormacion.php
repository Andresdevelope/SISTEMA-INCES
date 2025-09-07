<?php
require_once 'Database.php';

class ParticipanteFormacion
{
    private $conn;
    private $table_name = "participante_formacion";

    public function __construct()
    {
        $database = Database::getInstance();
        $this->conn = $database->getConnection();
    }

    // Método para obtener las asignaciones de un participante
    public function obtenerAsignacionPorParticipante($id_participante)
    {
        $query = "SELECT * FROM " . $this->table_name . " WHERE id_participante = :id_participante";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_participante', $id_participante, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Método para asignar un participante a una formación con un instructor
    public function asignar($id_participante, $id_formacion, $id_instructor)
    {
        $query = "INSERT INTO " . $this->table_name . " (id_participante, id_formacion, id_instructor) VALUES (:id_participante, :id_formacion, :id_instructor)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_participante', $id_participante, PDO::PARAM_INT);
        $stmt->bindParam(':id_formacion', $id_formacion, PDO::PARAM_INT);
        $stmt->bindParam(':id_instructor', $id_instructor, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            return ["success" => true, "mensaje" => "Participante asignado exitosamente."];
        } else {
            $errorInfo = $stmt->errorInfo();
            return ["success" => false, "mensaje" => "Error al asignar participante: " . $errorInfo[2]];
        }
    }

    // Verifica si el participante existe
    public function existeParticipante($id_participante)
    {
        $query = "SELECT 1 FROM participante WHERE id_participante = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id_participante, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() ? true : false;
    }

    // Verifica si la formación existe
    public function existeFormacion($id_formacion)
    {
        $query = "SELECT 1 FROM formacion WHERE id_formacion = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id_formacion, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() ? true : false;
    }

    // Verifica si el instructor existe
    public function existeInstructor($id_instructor)
    {
        $query = "SELECT 1 FROM instructor WHERE id_instructor = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id_instructor, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchColumn() ? true : false;
    }

    // Método para eliminar una asignación de participante a formación
    public function eliminarAsignacion($id_asignacion)
    {
        $query = "DELETE FROM " . $this->table_name . " WHERE id_participante_formacion = :id_asignacion";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id_asignacion', $id_asignacion, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            return ["success" => true, "mensaje" => "Asignación eliminada correctamente."];
        } else {
            $errorInfo = $stmt->errorInfo();
            return ["success" => false, "mensaje" => "Error: " . implode(" | ", $errorInfo)];
        }
    }
}
