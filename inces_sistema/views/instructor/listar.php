<?php
// Iniciar la sesión al comienzo
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Incluir archivos necesarios con rutas relativas
require_once __DIR__ . '/../../includes/verificar_sesion.php';
require_once __DIR__ . '/../../config.php';
require_once __DIR__ . '/../../controllers/instructorController.php';

// Título de la página
$page_title = "Instructores - Sistema INCES";
require_once __DIR__ . '/../../includes/header.php';

// Instanciar el controlador de instructores
$instructorController = new InstructorController();
$instructores = $instructorController->listar();
?>

<div class="container mt-5">
    <div class="card shadow mb-4">
        <div class="card-header bg-primary text-white">
            <h2 class="mb-0">Listado de Formadores</h2>
        </div>
        <div class="card-body">
            <a href="registrar_instructor.php" class="btn btn-secondary mb-3">Registrar Nuevo Formador</a>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nombres</th>
                            <th>Apellidos</th>
                            <th>Correo Electrónico</th>
                            <th>Teléfono</th>
                            <th>Formación</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (is_array($instructores) && count($instructores) > 0): ?>
                            <?php foreach ($instructores as $instructor): ?>
                                <tr>
                                    <td><?= htmlspecialchars($instructor['id_instructor'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($instructor['nombres'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($instructor['apellidos'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($instructor['correo_electronico'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($instructor['telefono'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($instructor['formaciones'] ?? 'No asignada', ENT_QUOTES, 'UTF-8') ?></td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center">
                                            <div class="btn-group" role="group" aria-label="Acciones" style="gap: 10px;">
                                                <a href="ver.php?id=<?= htmlspecialchars($instructor['id_instructor'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-info btn-sm mx-2">Ver</a>
                                                <a href="editar.php?id=<?= htmlspecialchars($instructor['id_instructor'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-warning btn-sm mx-2">Editar</a>
                                                <a href="eliminar.php?id=<?= htmlspecialchars($instructor['id_instructor'], ENT_QUOTES, 'UTF-8') ?>" class="btn btn-danger btn-sm mx-2" onclick="return confirm('¿Seguro que deseas eliminar este formador?')">Eliminar</a>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="text-center">No se encontraron Formadores.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
