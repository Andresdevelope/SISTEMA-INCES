<?php
$page_title = "Editar Instructor - Sistema INCES";
require_once '../../includes/header.php';
require_once '../../controllers/instructorController.php';
require_once '../../models/Formacion.php';

$instructorController = new InstructorController();
$formacionModel = new Formacion();
$formacionesResponse = $formacionModel->listar();
$formaciones = ($formacionesResponse['success']) ? $formacionesResponse['data'] : [];

// Validar el ID del instructor
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    echo "<div class='alert alert-danger'>ID de instructor inválido.</div>";
    require_once '../../includes/footer.php';
    exit();
}

// Obtener datos del instructor
$resultado = $instructorController->obtener($_GET['id']);
if (!$resultado['success']) {
    echo "<div class='alert alert-danger'>Instructor no encontrado.</div>";
    require_once '../../includes/footer.php';
    exit();
}
$instructor = $resultado['data'];

// Inicializar claves faltantes con valores vacíos
$instructor = array_merge([
    'tipo_identificacion' => '',
    'identificacion' => '',
    'nombres' => '',
    'apellidos' => '',
    'correo_electronico' => '',
    'telefono' => '',
    'fecha_nacimiento' => '',
    'grado_instruccion' => '',
], $instructor);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Captura de datos del formulario
    $tipo_identificacion = trim($_POST['tipo_identificacion'] ?? '');
    $identificacion      = trim($_POST['identificacion'] ?? '');
    $nombres             = trim($_POST['nombres'] ?? '');
    $apellidos           = trim($_POST['apellidos'] ?? '');
    $correo              = trim($_POST['correo'] ?? '');
    $telefono            = trim($_POST['telefono'] ?? '');
    $fecha_nacimiento    = trim($_POST['fecha_nacimiento'] ?? '');
    $grado_instruccion   = trim($_POST['grado_instruccion'] ?? '');

    // Validaciones
    if (empty($tipo_identificacion) || empty($identificacion) || empty($nombres) || empty($apellidos) || empty($correo) || empty($telefono) || empty($fecha_nacimiento) || empty($grado_instruccion)) {
        $error_message = "Todos los campos son requeridos.";
    } elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
        $error_message = "El correo electrónico no es válido.";
    } elseif (!preg_match('/^[0-9]+$/', $telefono)) {
        $error_message = "El teléfono solo debe contener números.";
    } elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $fecha_nacimiento)) {
        $error_message = "Formato de fecha no válido. Use YYYY-MM-DD.";
    } else {
        // Preparar datos para actualizar
        $data = [
            'tipo_identificacion' => $tipo_identificacion,
            'identificacion'      => $identificacion,
            'nombres'             => $nombres,
            'apellidos'           => $apellidos,
            'correo_electronico'  => $correo,
            'telefono'            => $telefono,
            'fecha_nacimiento'    => $fecha_nacimiento,
            'grado_instruccion'   => $grado_instruccion,
            'id_formacion_instructor' => trim($_POST['id_formacion_instructor'] ?? '')
        ];

        $resultadoEdicion = $instructorController->editar($_GET['id'], $data);
        if ($resultadoEdicion['success']) {
            $success_message = "Instructor actualizado exitosamente.";
            // Actualizar datos del formulario
            $resultado = $instructorController->obtener($_GET['id']);
            $instructor = $resultado['data'];
        } else {
            $error_message = $resultadoEdicion['mensaje'];
        }
    }
}

?>
<div class="container mt-5" style="max-width: 800px; margin:auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    <!-- Botón profesional para volver al listado (color azul) -->
    <div class="mb-3">
        <a href="listar.php" class="btn btn-primary">
            <i class="fas fa-arrow-left"></i> Volver al listado
        </a>
    </div>
    <h2 class="mb-4 text-center" style="color:#007bff;">Editar Instructor</h2>

    <?php if (isset($error_message)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
    <?php endif; ?>

    <?php if (isset($success_message)): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success_message) ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
        <!-- Sección: Datos de Identificación -->
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-id-card"></i> Datos de Identificación
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="tipo_identificacion" class="form-label">Tipo de Identificación</label>
                        <select name="tipo_identificacion" id="tipo_identificacion" class="form-control form-control-sm" required>
                            <option value="">Seleccione...</option>
                            <option value="V" <?= ($instructor['tipo_identificacion'] == 'V') ? 'selected' : '' ?>>
                                V - Cédula de Identidad
                            </option>
                            <option value="P" <?= ($instructor['tipo_identificacion'] == 'P') ? 'selected' : '' ?>>
                                Pasaporte
                            </option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="identificacion" class="form-label">Número de Identificación</label>
                        <input type="text" name="identificacion" id="identificacion" class="form-control form-control-sm"
                               value="<?= isset($instructor['identificacion']) ? htmlspecialchars($instructor['identificacion']) : '' ?>" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección: Datos Personales y de Contacto -->
        <div class="card shadow mb-4">
            <div class="card-header bg-success text-white">
                <i class="fas fa-user"></i> Datos Personales y de Contacto
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="nombres" class="form-label">Nombres</label>
                        <input type="text" name="nombres" id="nombres" class="form-control form-control-sm"
                               value="<?= isset($instructor['nombres']) ? htmlspecialchars($instructor['nombres']) : '' ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="apellidos" class="form-label">Apellidos</label>
                        <input type="text" name="apellidos" id="apellidos" class="form-control form-control-sm"
                               value="<?= isset($instructor['apellidos']) ? htmlspecialchars($instructor['apellidos']) : '' ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="correo" class="form-label">Correo Electrónico</label>
                        <input type="email" name="correo" id="correo" class="form-control form-control-sm"
                               value="<?= isset($instructor['correo_electronico']) ? htmlspecialchars($instructor['correo_electronico']) : '' ?>" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" name="telefono" id="telefono" class="form-control form-control-sm"
                               value="<?= isset($instructor['telefono']) ? htmlspecialchars($instructor['telefono']) : '' ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" class="form-control form-control-sm"
                               value="<?= isset($instructor['fecha_nacimiento']) ? htmlspecialchars($instructor['fecha_nacimiento']) : '' ?>" required>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección: Formación -->
        <div class="card shadow mb-4">
            <div class="card-header bg-info text-white">
                <i class="fas fa-graduation-cap"></i> Formación
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="grado_instruccion" class="form-label">Grado de Instrucción</label>
                        <select name="grado_instruccion" id="grado_instruccion" class="form-control form-control-sm" required>
                            <option value="" <?= empty($instructor['grado_instruccion']) ? 'selected' : '' ?>>Seleccione...</option>
                            <option value="Ninguno" <?= (isset($instructor['grado_instruccion']) && $instructor['grado_instruccion'] == 'Ninguno') ? 'selected' : '' ?>>Ninguno</option>
                            <option value="Primaria" <?= (isset($instructor['grado_instruccion']) && $instructor['grado_instruccion'] == 'Primaria') ? 'selected' : '' ?>>Primaria</option>
                            <option value="Secundaria" <?= (isset($instructor['grado_instruccion']) && $instructor['grado_instruccion'] == 'Secundaria') ? 'selected' : '' ?>>Secundaria</option>
                            <option value="Bachillerato" <?= (isset($instructor['grado_instruccion']) && $instructor['grado_instruccion'] == 'Bachillerato') ? 'selected' : '' ?>>Bachillerato</option>
                            <option value="Técnico" <?= (isset($instructor['grado_instruccion']) && $instructor['grado_instruccion'] == 'Técnico') ? 'selected' : '' ?>>Técnico</option>
                            <option value="Universitario" <?= (isset($instructor['grado_instruccion']) && $instructor['grado_instruccion'] == 'Universitario') ? 'selected' : '' ?>>Universitario</option>
                            <option value="Postgrado" <?= (isset($instructor['grado_instruccion']) && $instructor['grado_instruccion'] == 'Postgrado') ? 'selected' : '' ?>>Postgrado</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Nueva sección: Formación a impartir -->
        <div class="card shadow mb-4">
            <div class="card-header bg-info text-white">
                <i class="fas fa-chalkboard-teacher"></i> Formación a Impartir
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label for="id_formacion_instructor" class="form-label">Seleccione la Formación</label>
                    <select name="id_formacion_instructor" id="id_formacion_instructor" class="form-control" required>
                        <option value="">Seleccione...</option>
                        <?php foreach ($formaciones as $formacion): ?>
                            <option value="<?= htmlspecialchars($formacion['id_formacion']) ?>" 
                                <?= (isset($instructor['id_formacion_instructor']) && $instructor['id_formacion_instructor'] == $formacion['id_formacion']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($formacion['nombre_formacion']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>

        <!-- Botón de envío modificado para un tamaño más profesional (sin ancho completo y con padding extra) -->
        <div class="row">
            <div class="col-md-12 text-center mb-3">
                <button type="submit" class="btn btn-primary btn-lg px-5">
                    Actualizar Instructor
                </button>
            </div>
        </div>
    </form>
</div>
<?php require_once '../../includes/footer.php'; ?>