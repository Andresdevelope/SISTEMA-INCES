<?php
require_once __DIR__ . '/../models/Database.php';

try {
    $database = Database::getInstance();
    $conn = $database->getConnection();
    
    $id_formacion = $_POST['id_formacion'];
    
    // Primero, obtenemos la cantidad total de instructores para esta formación
    $queryCantidad = "SELECT COUNT(*) AS cantidad_instructores 
                       FROM instructor_formacion 
                       WHERE id_formacion = ?";
    $stmtCantidad = $conn->prepare($queryCantidad);
    $stmtCantidad->execute([$id_formacion]);
    $cantidad = $stmtCantidad->fetch(PDO::FETCH_ASSOC)['cantidad_instructores'];
    
    // Luego, obtenemos los detalles de los instructores
    $query = "SELECT i.id_instructor, i.nombres, i.apellidos 
              FROM instructor i 
              JOIN instructor_formacion fi ON i.id_instructor = fi.id_instructor 
              WHERE fi.id_formacion = ?;";
    $stmt = $conn->prepare($query);
    $stmt->execute([$id_formacion]);
    $instructores = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($instructores)) {
        echo json_encode(['success' => true, 'data' => $instructores, 'cantidad' => $cantidad]);
    } else {
        echo json_encode(['success' => false, 'data' => [], 'cantidad' => 0, 'message' => 'No se encontraron instructores para esta formación.']);

    }
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'data' => [], 'error' => $e->getMessage()]);
}
?>
