<?php
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../models/ParticipanteFormacion.php';

class ParticipanteFormacionController {
    // Método para asignar participante a formación
    public function asignar($id_participante, $id_formacion, $id_instructor) {
        $pfModel = new ParticipanteFormacion();
        // Validar la existencia de cada clave foránea
        if (!$pfModel->existeParticipante($id_participante)) {
            return ["success" => false, "mensaje" => "El participante no existe."];
        }
        if (!$pfModel->existeFormacion($id_formacion)) {
            return ["success" => false, "mensaje" => "La formación no existe."];
        }
        if (!$pfModel->existeInstructor($id_instructor)) {
            return ["success" => false, "mensaje" => "El instructor no existe."];
        }
        // Proceder con la asignación
        return $pfModel->asignar($id_participante, $id_formacion, $id_instructor);
    }
    
    // Método para eliminar asignación
    public function eliminarAsignacion($id_asignacion) {
        $database = Database::getInstance();
        $conn = $database->getConnection();
        
        $query = "DELETE FROM participante_formacion WHERE id_participante_formacion = :id_asignacion";
        $stmt = $conn->prepare($query);
        $stmt->bindValue(':id_asignacion', $id_asignacion, PDO::PARAM_INT);
        
        if ($stmt->execute()) {
            return ["success" => true, "mensaje" => "Asignación eliminada correctamente."];
        } else {
            $errorInfo = $stmt->errorInfo();
            return ["success" => false, "mensaje" => "Error al eliminar asignación: " . $errorInfo[2]];
        }
    }
}
