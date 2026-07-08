<?php require __DIR__ . '/../layout/header.php'; ?>

<section class="crud">
  <div class="crud-encabezado">
    <h2>Puntuaciones</h2>
    <a class="boton" href="index.php?c=puntuacion&a=create">+ Nueva puntuación</a>
  </div>

  <table class="tabla">
    <thead>
      <tr><th>ID</th><th>Usuario</th><th>Juego</th><th>Puntaje</th><th>Fecha</th><th>Acciones</th></tr>
    </thead>
    <tbody>
      <?php foreach ($puntuaciones as $p): ?>
      <tr>
        <td><?= $p['id'] ?></td>
        <td><?= htmlspecialchars($p['usuario_nombre']) ?></td>
        <td><?= htmlspecialchars($p['juego_nombre']) ?></td>
        <td><?= $p['puntaje'] ?></td>
        <td><?= htmlspecialchars($p['fecha']) ?></td>
        <td>
          <a href="index.php?c=puntuacion&a=edit&id=<?= $p['id'] ?>">Editar</a>
          <a href="index.php?c=puntuacion&a=delete&id=<?= $p['id'] ?>"
             onclick="return confirm('¿Eliminar esta puntuación?');" class="enlace-peligro">Eliminar</a>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($puntuaciones)): ?>
      <tr><td colspan="6">No hay puntuaciones registradas todavía.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
