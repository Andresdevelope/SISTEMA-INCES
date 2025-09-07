<?php
require_once 'C:/xampp/htdocs/sistema_definitivo/inces_sistema/includes/verificar_sesion.php';
$page_title = "Ver Formador - Sistema INCES";
require_once '../../includes/header.php';
require_once '../../controllers/instructorController.php';

$instructorController = new InstructorController();

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>ID inválido.</div></div>";
    require_once '../../includes/footer.php';
    exit();
}

$id = $_GET['id'];
$resultado = $instructorController->obtener($id);
if (!$resultado['success']) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>" . htmlspecialchars($resultado['mensaje']) . "</div></div>";
    require_once '../../includes/footer.php';
    exit();
}
$instructor = $resultado['data'];

$database = Database::getInstance();
$conn = $database->getConnection();
$query = "SELECT f.nombre_formacion 
          FROM instructor_formacion iform 
          JOIN formacion f ON iform.id_formacion = f.id_formacion 
          WHERE iform.id_instructor = :id_instructor";
$stmt = $conn->prepare($query);
$stmt->bindParam(':id_instructor', $id, PDO::PARAM_INT);
$stmt->execute();
$formaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container my-5">
    <div class="card shadow-sm" style="border: none;">
        <!-- Header with gradient and left-aligned "Volver" button -->
        <div class="card-header text-white py-3" style="background: linear-gradient(90deg, #007bff, #0056b3); border-bottom: 2px solid rgba(0,0,0,0.1);">
            <div class="d-flex align-items-center">
                <a href="listar.php" class="btn btn-outline-light btn-sm me-3">
                    <i class="fas fa-arrow-left"></i> Volver al listado
                </a>
                <h3 class="mb-0 flex-grow-1 text-center" style="font-weight: 600; letter-spacing: 0.5px;">
                    <i class="fas fa-user-graduate me-2"></i> Información del Formador
                </h3>
                <div style="width: 80px;"></div>
            </div>
        </div>
        <!-- Body reorganizado en secciones individuales -->
        <div class="card-body" style="background-color: #f8f9fa;">
            <!-- Sección: Datos de Identificación -->
            <div class="mb-4">
                <h5 class="text-uppercase text-primary border-bottom pb-2 mb-3">Datos de Identificación</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="bg-white p-3 rounded shadow-sm">
                            <h6 class="text-uppercase text-secondary mb-2">ID</h6>
                            <p><?= htmlspecialchars($instructor['id_instructor']) ?></p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="bg-white p-3 rounded shadow-sm">
                            <h6 class="text-uppercase text-secondary mb-2">Tipo de Identificación</h6>
                            <p><?= htmlspecialchars($instructor['tipo_identificacion']) ?></p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="bg-white p-3 rounded shadow-sm">
                            <h6 class="text-uppercase text-secondary mb-2">Número de Identificación</h6>
                            <p><?= htmlspecialchars($instructor['identificacion']) ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Sección: Datos Personales y de Contacto -->
            <div class="mb-4">
                <h5 class="text-uppercase text-primary border-bottom pb-2 mb-3">Datos Personales y de Contacto</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="bg-white p-3 rounded shadow-sm">
                            <h6 class="text-uppercase text-secondary mb-2">Nombres</h6>
                            <p><?= htmlspecialchars($instructor['nombres']) ?></p>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <div class="bg-white p-3 rounded shadow-sm">
                            <h6 class="text-uppercase text-secondary mb-2">Apellidos</h6>
                            <p><?= htmlspecialchars($instructor['apellidos']) ?></p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <div class="bg-white p-3 rounded shadow-sm">
                            <h6 class="text-uppercase text-secondary mb-2">Correo Electrónico</h6>
                            <p><?= htmlspecialchars($instructor['correo_electronico']) ?></p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="bg-white p-3 rounded shadow-sm">
                            <h6 class="text-uppercase text-secondary mb-2">Teléfono</h6>
                            <p><?= htmlspecialchars($instructor['telefono']) ?></p>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="bg-white p-3 rounded shadow-sm">
                            <h6 class="text-uppercase text-secondary mb-2">Fecha de Nacimiento</h6>
                            <p><?= htmlspecialchars($instructor['fecha_nacimiento']) ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Sección: Datos Académicos -->
            <div class="mb-4">
                <h5 class="text-uppercase text-primary border-bottom pb-2 mb-3">Datos Académicos</h5>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="bg-white p-3 rounded shadow-sm">
                            <h6 class="text-uppercase text-secondary mb-2">Grado de Instrucción</h6>
                            <p><?= htmlspecialchars($instructor['grado_instruccion']) ?></p>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Sección: Formación(es) que Imparte -->
            <div class="mb-4">
                <h5 class="text-uppercase text-primary border-bottom pb-2 mb-3">Formación(es) que Imparte</h5>
                <?php if (!empty($formaciones)): ?>
                    <ul class="list-group">
                        <?php foreach ($formaciones as $formacion): ?>
                            <li class="list-group-item"><?= htmlspecialchars($formacion['nombre_formacion']) ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted">No asignado a ninguna formación.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php require_once '../../includes/footer.php'; ?>
