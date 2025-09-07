<?php
// Incluir encabezado y conexión a la base de datos
require_once __DIR__ . '/../../includes/header.php';
require_once __DIR__ . '/../../models/Database.php';

try {
    // Obtener asignaciones con join entre participante_formacion, participante, formacion e instructor
    $database = Database::getInstance();
    $conn = $database->getConnection();
    $query = "SELECT 
                pf.id_participante_formacion, 
                p.id_participante, 
                p.identificacion, 
                p.nombres, 
                p.apellidos, 
                f.nombre_formacion, 
                i.nombres AS instructor_nombres, 
                i.apellidos AS instructor_apellidos
              FROM participante_formacion pf 
              JOIN participante p ON pf.id_participante = p.id_participante 
              JOIN formacion f ON pf.id_formacion = f.id_formacion
              JOIN instructor i ON pf.id_instructor = i.id_instructor";
    $stmt = $conn->prepare($query);
    $stmt->execute();
    $asignaciones = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (Exception $e) {
    die("Error al obtener las asignaciones: " . $e->getMessage());
}
?>

<div class="container mt-5">
    <!-- Mensajes de alerta -->
    <?php if (isset($_GET['mensaje'])): ?>
        <div class="alert alert-success"><?= htmlspecialchars($_GET['mensaje'], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>
    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8') ?></div>
    <?php endif; ?>

    <!-- Inicio de la Card -->
    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h2 class="mb-0">Asignaciones de Participantes a Formaciones</h2>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>ID Asignación</th>
                            <th>Identificación Participante</th>
                            <th>Nombres y Apellidos</th>
                            <th>Formación</th>
                            <th>Instructor</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($asignaciones)): ?>
                            <?php foreach ($asignaciones as $asignacion): ?>
                                <tr>
                                    <td><?= htmlspecialchars($asignacion['id_participante_formacion'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($asignacion['identificacion'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($asignacion['nombres'] . " " . $asignacion['apellidos'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($asignacion['nombre_formacion'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td><?= htmlspecialchars($asignacion['instructor_nombres'] . " " . $asignacion['instructor_apellidos'], ENT_QUOTES, 'UTF-8') ?></td>
                                    <td>
                                        <a href="/sistema_definitivo/inces_sistema/controllers/eliminarAsignacion.php?id=<?= htmlspecialchars($asignacion['id_participante_formacion'], ENT_QUOTES, 'UTF-8') ?>" 
                                           onclick="return confirm('¿Deseas eliminar esta asignación?');" 
                                           class="btn btn-danger btn-sm">
                                           Eliminar
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center">No hay asignaciones registradas.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <!-- Botón para exportar todos los participantes -->
            <div class="text-right mt-3">
                <a href="../../controllers/exportarTodosParticipantesPDF.php" class="btn btn-success">
                    EXPORTAR A TODOS LOS PARTICIPANTES EN PDF
                </a>
            </div>
        </div>
    </div>
    <!-- Fin de la Card -->
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
