<form action="/sistema_definitivo/inces_sistema/controllers/asignarParticipante.php" method="post">
    <!-- Campo visible u oculto para el ID del participante -->
    <input type="hidden" name="id_participante" value="<?= htmlspecialchars($id_participante) ?>">
    
    <!-- Campo visible u oculto para el ID de la formación a la que se asigna -->
    <input type="hidden" name="id_formacion" value="<?= htmlspecialchars($id_formacion) ?>">

    <!-- Si se desea enviar manualmente el id_instructor, puede agregarse; si se omite, el controlador lo buscará -->
    <!-- <input type="hidden" name="id_instructor" value="<?= htmlspecialchars($id_instructor) ?>"> -->

    <!-- Otros campos y botón de envío -->
    <button type="submit" class="btn btn-primary">Asignar Participante</button>
</form>
