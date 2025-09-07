<?php
ob_start();
// registrar.php
// Página para registrar un nuevo usuario

$page_title = "Registrar Usuario - Sistema INCES";
require_once "../../includes/header.php";
require_once '../../controllers/usuarioController.php';

$usuarioController = new UsuarioController();

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Campos requeridos
    $camposRequeridos = [
        'nombre_usuario', 
        'password', 
        'tipo_usuario', 
        'correo_electronico',
        'pregunta_seguridad_1',
        'respuesta_seguridad_1',
        'pregunta_seguridad_2',
        'respuesta_seguridad_2'
    ];

    $camposVacios = [];
    foreach ($camposRequeridos as $campo) {
        if (empty(trim($_POST[$campo] ?? ''))) {
            $camposVacios[] = $campo;
        }
    }

    if (!empty($camposVacios)) {
        $error_message = "Los siguientes campos son requeridos: " . 
                        implode(', ', str_replace('_', ' ', $camposVacios));
    } else {
        $nombre_usuario = trim($_POST['nombre_usuario']);
        $password = trim($_POST['password']);
        $tipo_usuario = trim($_POST['tipo_usuario']);
        $correo_electronico = trim($_POST['correo_electronico']);
        
        $data = [
            'nombre_usuario' => $nombre_usuario,
            'password' => $password,
            'tipo_usuario' => $tipo_usuario,
            'correo_electronico' => $correo_electronico,
            'pregunta_seguridad_1' => trim($_POST['pregunta_seguridad_1']),
            'respuesta_seguridad_1' => trim($_POST['respuesta_seguridad_1']),
            'pregunta_seguridad_2' => trim($_POST['pregunta_seguridad_2']),
            'respuesta_seguridad_2' => trim($_POST['respuesta_seguridad_2'])
        ];

        $resultado = $usuarioController->registrar($data);
        if ($resultado['success']) {
            $success_message = $resultado['mensaje'];
        } else {
            $error_message = $resultado['mensaje'];
        }
    }
}

?>
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg">
                <div class="card-header bg-primary text-white text-center">
                    <h2 class="mb-0">Registrar Usuario</h2>
                </div>
                <div class="card-body">
                    <?php if (!empty($error_message)): ?>
                        <div class="alert alert-danger"><?= htmlspecialchars($error_message) ?></div>
                    <?php endif; ?>

                    <?php if (!empty($success_message)): ?>
                        <div class="alert alert-success"><?= htmlspecialchars($success_message) ?></div>
                    <?php endif; ?>

                    <form method="post">
                        <div class="form-group">
                            <label for="nombre_usuario">Nombre de Usuario</label>
                            <input type="text" class="form-control" id="nombre_usuario" name="nombre_usuario" required placeholder="Usuario" value="<?= isset($_POST['nombre_usuario']) ? htmlspecialchars($_POST['nombre_usuario']) : '' ?>">
                        </div>
                        <div class="form-group">
                            <label for="password">Contraseña</label>
                            <input type="password" class="form-control" id="password" name="password" required placeholder="Contraseña">
                        </div>
                        <div class="form-group">
                            <label for="tipo_usuario">Tipo de Usuario</label>
                            <select class="form-control" id="tipo_usuario" name="tipo_usuario" required>
                                <option value="admin" <?= isset($_POST['tipo_usuario']) && $_POST['tipo_usuario'] == 'admin' ? 'selected' : '' ?>>Admin</option>
                                <option value="auxiliar" <?= isset($_POST['tipo_usuario']) && $_POST['tipo_usuario'] == 'auxiliar' ? 'selected' : '' ?>>Auxiliar</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="correo_electronico">Correo Electrónico</label>
                            <input type="email" class="form-control" id="correo_electronico" name="correo_electronico" required placeholder="correo@ejemplo.com" value="<?= isset($_POST['correo_electronico']) ? htmlspecialchars($_POST['correo_electronico']) : '' ?>">
                        </div>
                        <!-- Pregunta de Seguridad 1 -->
<div class="form-group">
    <label for="pregunta_seguridad_1">Pregunta de Seguridad 1</label>
    <input type="text" class="form-control" id="pregunta_seguridad_1" name="pregunta_seguridad_1" value="¿Cuál es tu color favorito?" readonly>
</div>

<!-- Respuesta de Seguridad 1 -->
<div class="form-group">
    <label for="respuesta_seguridad_1">Respuesta de Seguridad 1</label>
    <input type="text" class="form-control" id="respuesta_seguridad_1" name="respuesta_seguridad_1" required placeholder="Respuesta">
</div>

<!-- Pregunta de Seguridad 2 -->
<div class="form-group">
    <label for="pregunta_seguridad_2">Pregunta de Seguridad 2</label>
    <input type="text" class="form-control" id="pregunta_seguridad_2" name="pregunta_seguridad_2" value="¿Cuál es tu animal favorito?" readonly>
</div>

<!-- Respuesta de Seguridad 2 -->
<div class="form-group">
    <label for="respuesta_seguridad_2">Respuesta de Seguridad 2</label>
    <input type="text" class="form-control" id="respuesta_seguridad_2" name="respuesta_seguridad_2" required placeholder="Respuesta">
</div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary">Registrar</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once "../../includes/footer.php"; ?>
