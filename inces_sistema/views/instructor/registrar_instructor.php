<?php
// registrar_instructor_template.php
// Página para registrar un nuevo instructor con diseño de plantilla atractiva

$page_title = "Registrar Instructor - Sistema INCES";
require_once "../../includes/header.php";
require_once '../../controllers/instructorController.php';
require_once '../../models/Formacion.php';

$instructorController = new InstructorController();
$formacionModel = new Formacion();
$formacionesResponse = $formacionModel->listar();
$formaciones = ($formacionesResponse['success']) ? $formacionesResponse['data'] : [];

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tipo_identificacion        = trim($_POST['tipo_identificacion'] ?? '');
    $identificacion             = trim($_POST['identificacion'] ?? '');
    $nombres                    = trim($_POST['nombres']);
    $apellidos                  = trim($_POST['apellidos']);
    $correo                     = trim($_POST['correo']);
    $telefono                   = trim($_POST['telefono']);
    $fecha_nacimiento           = trim($_POST['fecha_nacimiento']);
    $grado_instruccion          = trim($_POST['grado_instruccion']);
    $id_formacion_instructor    = trim($_POST['id_formacion_instructor'] ?? '');

    $campos_requeridos = [
        'Tipo identificación'   => $tipo_identificacion,
        'Número identificación' => $identificacion,
        'Nombres'               => $nombres,
        'Apellidos'             => $apellidos,
        'Correo'                => $correo,
        'Teléfono'              => $telefono,
        'Fecha nacimiento'      => $fecha_nacimiento,
        'Grado instrucción'     => $grado_instruccion,
        'Formación a impartir'  => $id_formacion_instructor
    ];

    foreach ($campos_requeridos as $campo => $valor) {
        if (empty($valor)) {
            $error_message = "El campo $campo es requerido";
            break;
        }
    }

    if (empty($error_message)) {
        // Validación de nombres y apellidos
        if (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $nombres)) {
            $error_message = "Los nombres solo deben contener letras";
        } elseif (!preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/', $apellidos)) {
            $error_message = "Los apellidos solo deben contener letras";
        }
        // Validación de correo
        elseif (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            $error_message = "El correo electrónico no es válido.";
        }
        // Validación de teléfono
        elseif (!preg_match('/^[0-9]+$/', $telefono)) {
            $error_message = "El teléfono solo debe contener números.";
        }
        // Validación de identificación
        elseif ($tipo_identificacion == 'V' && !preg_match('/^\d{7,8}$/', $identificacion)) {
            $error_message = "Número de cédula no válido. Debe tener entre 7 y 8 dígitos.";
        } elseif ($tipo_identificacion == 'P' && !preg_match('/^[A-Za-z]\d{7,8}$/', $identificacion)) {
            $error_message = "Número de pasaporte no válido. Debe tener una letra seguida de 7 u 8 dígitos.";
        }
    }
    
    if (empty($error_message)) {
        $data = [
            'tipo_identificacion'      => $tipo_identificacion,
            'identificacion'           => $identificacion,
            'nombres'                  => $nombres,
            'apellidos'                => $apellidos,
            'correo'                   => $correo,
            'telefono'                 => $telefono,
            'fecha_nacimiento'         => $fecha_nacimiento,
            'grado_instruccion'        => $grado_instruccion,
            'id_formacion_instructor'  => $id_formacion_instructor
        ];
        
        $resultado = $instructorController->registrar($data);

        if ($resultado['success']) {
            $success_message = "Registro de instructor exitoso.";
        } else {
            $error_message = $resultado['mensaje'];
        }
    }
}
?>

<!-- Botón para volver al listado -->
<div class="container mt-3" style="max-width: 800px; margin:auto;">
    <a href="listar.php" class="btn btn-primary" style="display:inline-block;">
        <i class="fas fa-arrow-left"></i> Volver al listado
    </a>
</div>
<div class="container mt-5" style="max-width: 800px; margin:auto; background-color: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
    <h2 class="mb-4 text-center" style="color:#007bff;">Registrar Nuevo Formador</h2>

    <?php if(!empty($error_message)): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
    <?php endif; ?>
    <?php if(!empty($success_message)): ?>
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
                            <option value="V" <?= (isset($_POST['tipo_identificacion']) && $_POST['tipo_identificacion']=='V') ? 'selected' : '' ?>>
                                V - Cédula de Identidad
                            </option>
                            <option value="P" <?= (isset($_POST['tipo_identificacion']) && $_POST['tipo_identificacion']=='P') ? 'selected' : '' ?>>
                                P - Pasaporte
                            </option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label for="identificacion" class="form-label">Número de Identificación</label>
                        <input type="text" name="identificacion" id="identificacion" 
                        class="form-control form-control-sm"
                        value="<?= isset($_POST['identificacion']) ? htmlspecialchars($_POST['identificacion']) : '' ?>" 
                         required>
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
                               value="<?= isset($_POST['nombres']) ? htmlspecialchars($_POST['nombres']) : '' ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="apellidos" class="form-label">Apellidos</label>
                        <input type="text" name="apellidos" id="apellidos" class="form-control form-control-sm"
                               value="<?= isset($_POST['apellidos']) ? htmlspecialchars($_POST['apellidos']) : '' ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="correo" class="form-label">Correo Electrónico</label>
                        <input type="email" name="correo" id="correo" class="form-control form-control-sm"
                               value="<?= isset($_POST['correo']) ? htmlspecialchars($_POST['correo']) : '' ?>" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="text" name="telefono" id="telefono" class="form-control form-control-sm"
                               value="<?= isset($_POST['telefono']) ? htmlspecialchars($_POST['telefono']) : '' ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label for="fecha_nacimiento" class="form-label">Fecha de Nacimiento</label>
                        <input type="date" name="fecha_nacimiento" id="fecha_nacimiento" class="form-control form-control-sm"
                               value="<?= isset($_POST['fecha_nacimiento']) ? htmlspecialchars($_POST['fecha_nacimiento']) : '' ?>" required>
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
                            <option value="">Seleccione...</option>
                            <option value="Ninguno" <?= (isset($_POST['grado_instruccion']) && $_POST['grado_instruccion']=='Ninguno') ? 'selected' : '' ?>>Ninguno</option>
                            <option value="Primaria" <?= (isset($_POST['grado_instruccion']) && $_POST['grado_instruccion']=='Primaria') ? 'selected' : '' ?>>Primaria</option>
                            <option value="Secundaria" <?= (isset($_POST['grado_instruccion']) && $_POST['grado_instruccion']=='Secundaria') ? 'selected' : '' ?>>Secundaria</option>
                            <option value="Bachillerato" <?= (isset($_POST['grado_instruccion']) && $_POST['grado_instruccion']=='Bachillerato') ? 'selected' : '' ?>>Bachillerato</option>
                            <option value="Técnico" <?= (isset($_POST['grado_instruccion']) && $_POST['grado_instruccion']=='Técnico') ? 'selected' : '' ?>>Técnico</option>
                            <option value="Universitario" <?= (isset($_POST['grado_instruccion']) && $_POST['grado_instruccion']=='Universitario') ? 'selected' : '' ?>>Universitario</option>
                            <option value="Postgrado" <?= (isset($_POST['grado_instruccion']) && $_POST['grado_instruccion']=='Postgrado') ? 'selected' : '' ?>>Postgrado</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sección: Formación a Impartir -->
        <div class="card shadow mb-4">
            <div class="card-header bg-secondary text-white">
                <i class="fas fa-chalkboard-teacher"></i> Formación a Impartir
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="id_formacion_instructor" class="form-label">Seleccione la Formación</label>
                        <select name="id_formacion_instructor" id="id_formacion_instructor" class="form-control form-control-sm" required>
                            <option value="">Seleccione...</option>
                            <?php foreach($formaciones as $formacion): ?>
                                <option value="<?= htmlspecialchars($formacion['id_formacion']) ?>" 
                                    <?= (isset($_POST['id_formacion_instructor']) && $_POST['id_formacion_instructor'] == $formacion['id_formacion']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($formacion['nombre_formacion']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Botón de envío -->
        <div class="row">
            <div class="col-md-12 text-center mb-3">
                <button type="submit" class="btn btn-primary" style="width:auto; padding: 10px 20px;">
                    Registrar
                </button>
            </div>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    var tipoSelect = document.getElementById('tipo_identificacion');
    var identificacionInput = document.getElementById('identificacion');

    function actualizarValidacionIdentificacion(){
        var tipo = tipoSelect.value;
        if(tipo === 'V'){
            identificacionInput.setAttribute('pattern', '^\\d{7,8}$');
            identificacionInput.setAttribute('placeholder', 'Ej: 12345678');
        } else if(tipo === 'P'){
            identificacionInput.setAttribute('pattern', '^[A-Za-z]\\d{7,8}$');
            identificacionInput.setAttribute('placeholder', 'Ej: A12345678');
        } else {
            identificacionInput.removeAttribute('pattern');
            identificacionInput.setAttribute('placeholder', '');
        }
    }
    actualizarValidacionIdentificacion();
    tipoSelect.addEventListener('change', actualizarValidacionIdentificacion);
});
</script>

<?php require_once "../../includes/footer.php"; ?>
