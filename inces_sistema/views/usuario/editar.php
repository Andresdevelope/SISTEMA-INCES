<?php
require_once '../../includes/verificar_sesion.php';
require_once '../../controllers/usuarioController.php';

// Verificar si se proporcionó un ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: listar.php?error=ID no proporcionado');
    exit;
}

$id = $_GET['id'];
$controller = new UsuarioController();
$resultado = $controller->obtener($id);

if (!$resultado['success']) {
    header('Location: listar.php?error=' . urlencode($resultado['mensaje']));
    exit;
}

$usuario = $resultado['data'];
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario - INCES</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="../../assets/css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="../../assets/css/all.min.css">
    <style>
        .card {
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .btn-action {
            min-width: 120px;
        }
        .container {
            padding-top: 20px;
            padding-bottom: 20px;
        }
    </style>
</head>
<body class="bg-light">
    <?php include '../../includes/header.php'; ?>
    
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="fas fa-user-edit"></i> Editar Usuario</h4>
                    </div>
                    <div class="card-body">
                        <?php if (isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-triangle"></i> <?php echo $_SESSION['error']; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <?php unset($_SESSION['error']); ?>
                        <?php endif; ?>

                        <?php if (isset($_SESSION['success'])): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle"></i> <?php echo $_SESSION['success']; ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                            <?php unset($_SESSION['success']); ?>
                        <?php endif; ?>

                        <form action="../../controllers/procesar_usuario.php" method="POST">
                            <input type="hidden" name="id" value="<?php echo htmlspecialchars($usuario['id_usuario']); ?>">
                            <input type="hidden" name="action" value="editar">
                            
                            <div class="form-group">
                                <label for="nombre_usuario" class="form-label">
                                    <i class="fas fa-user"></i> Nombre de Usuario
                                </label>
                                <input type="text" class="form-control" id="nombre_usuario" name="nombre_usuario" 
                                       value="<?php echo htmlspecialchars($usuario['nombre_usuario']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock"></i> Contraseña
                                </label>
                                <input type="password" class="form-control" id="password" name="password">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle"></i> Dejar en blanco para mantener la contraseña actual
                                </small>
                            </div>

                            <div class="form-group">
                                <label for="tipo_usuario" class="form-label">
                                    <i class="fas fa-user-tag"></i> Tipo de Usuario
                                </label>
                                <select class="form-control" id="tipo_usuario" name="tipo_usuario" required>
                                    <option value="Administrador" <?php echo $usuario['tipo_usuario'] == 'Administrador' ? 'selected' : ''; ?>>
                                        Administrador
                                    </option>
                                    <option value="Auxiliar" <?php echo $usuario['tipo_usuario'] == 'Auxiliar' ? 'selected' : ''; ?>>
                                        Auxiliar
                                    </option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="correo_electronico" class="form-label">
                                    <i class="fas fa-envelope"></i> Correo Electrónico
                                </label>
                                <input type="email" class="form-control" id="correo_electronico" name="correo_electronico" 
                                       value="<?php echo htmlspecialchars($usuario['correo_electronico']); ?>" required>
                            </div>

                            <div class="form-group">
                                <label for="pregunta_seguridad_1" class="form-label">
                                    <i class="fas fa-question-circle"></i> Pregunta de Seguridad 1
                                </label>
                                <input type="text" class="form-control" id="pregunta_seguridad_1" name="pregunta_seguridad_1" 
                                       value="<?php echo htmlspecialchars($usuario['pregunta_seguridad_1']); ?>">
                            </div>

                            <div class="form-group">
                                <label for="respuesta_seguridad_1" class="form-label">
                                    <i class="fas fa-key"></i> Respuesta de Seguridad 1
                                </label>
                                <input type="text" class="form-control" id="respuesta_seguridad_1" name="respuesta_seguridad_1" 
                                       value="<?php echo htmlspecialchars($usuario['respuesta_seguridad_1']); ?>">
                            </div>

                            <div class="form-group">
                                <label for="pregunta_seguridad_2" class="form-label">
                                    <i class="fas fa-question-circle"></i> Pregunta de Seguridad 2
                                </label>
                                <input type="text" class="form-control" id="pregunta_seguridad_2" name="pregunta_seguridad_2" 
                                       value="<?php echo htmlspecialchars($usuario['pregunta_seguridad_2']); ?>">
                            </div>

                            <div class="form-group">
                                <label for="respuesta_seguridad_2" class="form-label">
                                    <i class="fas fa-key"></i> Respuesta de Seguridad 2
                                </label>
                                <input type="text" class="form-control" id="respuesta_seguridad_2" name="respuesta_seguridad_2" 
                                       value="<?php echo htmlspecialchars($usuario['respuesta_seguridad_2']); ?>">
                            </div>

                            <div class="form-group mt-4 text-center">
                                <button type="submit" class="btn btn-primary btn-action">
                                    <i class="fas fa-save"></i> Actualizar Usuario
                                </button>
                                <a href="listar.php" class="btn btn-secondary btn-action ms-2">
                                    <i class="fas fa-times"></i> Cancelar
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include '../../includes/footer.php'; ?>
    
    <!-- JavaScript -->
    <script src="../../assets/js/jquery.min.js"></script>
    <script src="../../assets/js/bootstrap.bundle.min.js"></script>
</body>
</html>
