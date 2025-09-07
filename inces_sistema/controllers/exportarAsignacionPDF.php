<?php
/**
 * Exportación de asignaciones a PDF.
 *
 * Este controlador consulta las asignaciones y genera un archivo PDF utilizando FPDF.
 * Asegúrate de haber descargado FPDF desde http://www.fpdf.org y colocar fpdf.php en:
 * /c:/xampp/htdocs/sistema_definitivo/libs/fpdf/fpdf.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);

try {
    // Resolver ruta de Database.php
    $databasePath = realpath(__DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'Database.php');
    if (!$databasePath) {
        throw new Exception("No se encontró Database.php en la ruta especificada");
    }
    require_once $databasePath;

    // Definir ruta de fuentes para FPDF
    define('FPDF_FONTPATH', "c:/xampp/htdocs/sistema_definitivo/libs/fpdf/font/");

    // Incluir FPDF usando ruta absoluta sin realpath()
    $fpdfPath = realpath(__DIR__."/../../libs/fpdf/fpdf.php");
    if (!$fpdfPath || !file_exists($fpdfPath)) {
        throw new Exception("Archivo FPDF no encontrado en: ".$fpdfPath);
    }
    require_once $fpdfPath;
    

    // Verificar que la clase FPDF esté cargada
    if (!class_exists('FPDF')) {
        throw new Exception("La clase FPDF no fue encontrada después de incluir '$fpdfPath'. Verifica la integridad del archivo.");
    }

    $database = Database::getInstance();
    $conn = $database->getConnection();

    // Consulta SQL para obtener las asignaciones
    if (!isset($_GET['id']) || empty($_GET['id'])) {
        throw new Exception("ID de asignación no proporcionado.");
    }
    $id_asignacion = $_GET['id'];

    $query = "SELECT pf.id_participante_formacion, p.identificacion, 
                 CONCAT(p.nombres, ' ', p.apellidos) AS nombreCompleto, f.nombre_formacion, 
                 pf.duracion_horas, p.fecha_nacimiento
          FROM participante_formacion pf 
          JOIN participante p ON pf.id_participante = p.id_participante 
          JOIN formacion f ON pf.id_formacion = f.id_formacion
          WHERE pf.id_participante_formacion = ?";

    $stmt = $conn->prepare($query);
    $stmt->execute([$id_asignacion]);

    $asignaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $pdf = new FPDF();
    $pdf->SetMargins(15, 25, 15);
    $pdf->SetAutoPageBreak(TRUE, 25);
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',12);

    // Encabezado de la tabla
    $pdf->Cell(40,10, 'ID Asignación', 1);
    $pdf->Cell(40,10, 'Identificación', 1);
    $pdf->Cell(60,10, 'Participante', 1);
    $pdf->Cell(50,10, 'Formación', 1);
    $pdf->Cell(30,10, 'Duración (Horas)', 1);
    $pdf->Cell(30,10, 'Fecha Nacimiento', 1);
    $pdf->Ln();

    $pdf->SetFont('Arial','',12);
    if (empty($asignaciones)) {
        throw new Exception("Asignación no encontrada.");
    }

    foreach ($asignaciones as $row) {
        $pdf->Cell(40,10, $row['id_participante_formacion'], 1);
        $pdf->Cell(40,10, $row['identificacion'], 1);
        $pdf->Cell(60,10, $row['nombreCompleto'], 1);
        $pdf->Cell(50,10, $row['nombre_formacion'], 1);
        $pdf->Cell(30,10, $row['duracion_horas'], 1);
        $pdf->Cell(30,10, $row['fecha_nacimiento'], 1);
        $pdf->Ln();
    }

    // Salida del PDF con nombre profesional
    $pdf->Output('D', 'Asignaciones_' . date("Ymd_His") . '.pdf');

} catch (Exception $e) {
    // En caso de error, se genera un PDF con el mensaje de error
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',16);
    $pdf->Cell(0,10, 'Error al generar el PDF:', 0, 1, 'C');
    $pdf->SetFont('Arial','',12);
    $pdf->MultiCell(0,10, $e->getMessage());
    $pdf->Output('D', 'Error_' . date("Ymd_His") . '.pdf');
}
?>
