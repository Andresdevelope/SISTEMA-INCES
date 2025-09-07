<?php

// Cambiar la ruta a verificar_sesion.php
require_once "../../includes/verificar_sesion.php";

// Verificar el tipo de usuario
if ($_SESSION['tipo_usuario'] !== 'Administrador') { // Verifica cualquier tipo no admin
    if (!headers_sent()) {
        header("Location: ../dashboard.php?error=Acceso denegado");
    } else {
        echo '<script>window.location.href="../dashboard.php?error=Acceso denegado";</script>';
    }
    exit();
}

// listar.php
// Página para listar usuarios

$page_title = "Listado de Usuarios - Sistema INCES";
require_once "../../includes/header.php";
require_once '../../controllers/usuarioController.php';

$usuarioController = new UsuarioController();
$resultado = $usuarioController->listar();

?>

<div class="container mt-5">
    <div class="card shadow mb-4">
        <!-- Encabezado azul con mayor espaciado vertical -->
        <div class="card-header bg-primary text-white text-center py-3">
            <h2 class="mb-0">Listado de Usuarios</h2>
        </div>
        <div class="card-body">
            <!-- Barra de acciones con botón y buscador -->
            <div class="d-flex justify-content-between align-items-center mb-3">
                <a href="registrar.php" class="btn btn-success">
                    <i class="fa fa-plus"></i> Registrar nuevo usuario
                </a>
                <!-- Se eliminó el buscador -->
            </div>

            <?php if (isset($_GET['mensaje'])): ?>
                <div class="alert alert-success"><?= htmlspecialchars($_GET['mensaje']) ?></div>
            <?php endif; ?>

            <?php if (isset($_GET['error'])): ?>
                <div class="alert alert-danger"><?= htmlspecialchars($_GET['error']) ?></div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead class="thead-light">
                        <tr>
                            <th>ID</th>
                            <th>Nombre de Usuario</th>
                            <th>Correo Electrónico</th>
                            <th>Tipo de Usuario</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($resultado['success']): ?>
                            <?php foreach ($resultado['data'] as $usuario): ?>
                                <tr>
                                    <td><?= htmlspecialchars($usuario['id_usuario']) ?></td>
                                    <td><?= htmlspecialchars($usuario['nombre_usuario']) ?></td>
                                    <td><?= htmlspecialchars($usuario['correo_electronico']) ?></td>
                                    <td><?= htmlspecialchars($usuario['tipo_usuario']) ?></td>
                                    <td>
                                        <a href="editar.php?id=<?= htmlspecialchars($usuario['id_usuario']) ?>" class="btn btn-warning btn-sm">Editar</a>
                                        <a href="eliminar.php?id=<?= intval($usuario['id_usuario']) ?>" class="btn btn-danger btn-sm" 
                                           onclick="return confirm('¿Estás seguro de eliminar este usuario?');">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center"><?= htmlspecialchars($resultado['mensaje']) ?></td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once "../../includes/footer.php"; ?>
