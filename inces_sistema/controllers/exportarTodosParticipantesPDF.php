<?php
// Asegurar que no haya salida antes de la generación del PDF
ob_start();

/**
 * Exportación de todos los participantes a PDF con información adicional.
 *
 * Este controlador consulta todos los participantes junto con sus asignaciones y formaciones,
 * y genera un archivo PDF utilizando FPDF.
 * Asegúrate de haber descargado FPDF desde http://www.fpdf.org y colocar fpdf.php en:
 * /c:/xampp/htdocs/sistema_definitivo/libs/fpdf/fpdf.php
 */

error_reporting(E_ALL);
ini_set('display_errors', 0); // Cambiar a 0 para evitar que los errores interfieran con la salida del PDF

// Función para convertir de UTF-8 a ISO-8859-1
function convertirAISO($texto) {
    return iconv('UTF-8', 'ISO-8859-1//TRANSLIT//IGNORE', $texto);
}

try {
    // Resolver ruta de Database.php
    $databasePath = realpath(__DIR__ . DIRECTORY_SEPARATOR . '..' . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR . 'Database.php');
    if (!$databasePath) {
        throw new Exception("No se encontró Database.php en la ruta especificada");
    }
    require_once $databasePath;

    // Definir ruta de fuentes para FPDF
    define('FPDF_FONTPATH', "C:/xampp/htdocs/sistema_definitivo/inces_sistema/libs/fpdf/font/");

    // Incluir FPDF usando ruta absoluta
    $fpdfPath = "C:/xampp/htdocs/sistema_definitivo/inces_sistema/libs/fpdf/fpdf.php";
    if (!file_exists($fpdfPath)) {
        throw new Exception("No se encontró fpdf.php en: " . $fpdfPath);
    }
    require_once $fpdfPath;

    if (!class_exists('FPDF')) {
        throw new Exception("La clase FPDF no fue encontrada después de incluir '$fpdfPath'.");
    }

    // Extender FPDF para manejo de celdas y estilos
    class PDF extends FPDF {
        // Encabezado con fondo en orientación landscape
        function Header() {
            $this->SetFont('Arial','B',12);
            $this->SetFillColor(200,200,200);
            // Anchos definidos en landscape: total aproximado 270 mm
            $this->Cell(20,10, convertirAISO('ID'),1,0,'C',true);
            $this->Cell(35,10, convertirAISO('Identificación'),1,0,'C',true);
            $this->Cell(80,10, convertirAISO('Nombres y Apellidos'),1,0,'C',true);
            $this->Cell(70,10, convertirAISO('Formación'),1,0,'C',true);
            $this->Cell(65,10, convertirAISO('Instructor'),1,0,'C',true);
            $this->Ln();
        }
        function Footer(){
            $this->SetY(-15);
            $this->SetFont('Arial','I',8);
            $this->Cell(0,10, convertirAISO('Página ').$this->PageNo(),0,0,'C');
        }
        // Celda ajustable
        function CellFit($w, $h, $txt, $border=0, $ln=0, $align='', $fill=false) {
            $txt = convertirAISO($txt);
            $str_width = $this->GetStringWidth($txt);
            if ($str_width > 0) {
                $ratio = $w / $str_width;
                if ($ratio < 1) {
                    $char_width = $str_width / strlen($txt);
                    $chars_that_fit = floor(($w / $char_width) * 0.9);
                    if ($chars_that_fit < strlen($txt)) {
                        $txt = substr($txt, 0, $chars_that_fit) . '...';
                    }
                }
            }
            $this->Cell($w, $h, $txt, $border, $ln, $align, $fill);
        }
    }

    $database = Database::getInstance();
    $conn = $database->getConnection();
    $conn->exec("SET NAMES 'utf8'");
    $conn->exec("SET CHARACTER SET utf8");
    $conn->exec("SET COLLATION_CONNECTION = 'utf8_general_ci'");

    // Consulta actualizada para incluir el instructor
    $query = "SELECT pf.id_participante_formacion, 
                     p.identificacion, 
                     CONCAT(p.nombres, ' ', p.apellidos) AS nombreCompleto, 
                     f.nombre_formacion,
                     CONCAT(i.nombres, ' ', i.apellidos) AS instructorNombre
              FROM participante_formacion pf 
              JOIN participante p ON pf.id_participante = p.id_participante 
              JOIN formacion f ON pf.id_formacion = f.id_formacion
              JOIN instructor i ON pf.id_instructor = i.id_instructor";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $participantes = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Utilizar orientación landscape para contar con más ancho
    $pdf = new PDF('L', 'mm', 'A4');
    $pdf->AddPage();
    $pdf->SetFont('Arial','',11);

    if (!empty($participantes)) {
        foreach ($participantes as $row) {
            $pdf->CellFit(20,10, $row['id_participante_formacion'], 'LR',0,'C');
            $pdf->CellFit(35,10, $row['identificacion'], 'LR',0,'L');
            $pdf->CellFit(80,10, $row['nombreCompleto'], 'LR',0,'L');
            $pdf->CellFit(70,10, $row['nombre_formacion'], 'LR',0,'L');
            $pdf->CellFit(65,10, $row['instructorNombre'], 'LR',0,'L');
            $pdf->Ln();
        }
        // Línea final del cuadro
        $pdf->Cell(270,0,'','T');
    } else {
        $pdf->Cell(270,10, convertirAISO('No hay participantes registrados'), 1,0,'C');
    }

    ob_end_clean();
    $pdf->Output('D', 'Participantes_' . date("Ymd_His") . '.pdf');

} catch (Exception $e) {
    ob_end_clean();
    $pdf = new PDF('L', 'mm', 'A4');
    $pdf->AddPage();
    $pdf->SetFont('Arial','B',16);
    $pdf->Cell(0,10, convertirAISO('Error al generar el PDF:'), 0,1,'C');
    $pdf->SetFont('Arial','',12);
    $pdf->MultiCell(0,10, convertirAISO($e->getMessage()));
    $pdf->Output('D', 'Error_' . date("Ymd_His") . '.pdf');
}
?>
