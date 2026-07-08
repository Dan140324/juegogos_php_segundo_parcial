<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="crud">
  <div class="crud-encabezado">
    <h2>Comentarios</h2>
    <a class="boton" href="index.php?c=comentario&a=create">+ Nuevo comentario</a>
  </div>
  <table class="tabla">
    <thead><tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Juego</th><th>Mensaje</th><th>Fecha</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php foreach ($comentarios as $c): ?>
      <tr>
        <td><?= $c['id'] ?></td>
        <td><?= htmlspecialchars($c['nombre']) ?></td>
        <td><?= htmlspecialchars($c['correo']) ?></td>
        <td><?= htmlspecialchars($c['juego_nombre'] ?? '-') ?></td>
        <td><?= htmlspecialchars($c['mensaje']) ?></td>
        <td><?= htmlspecialchars($c['fecha']) ?></td>
        <td>
          <a href="index.php?c=comentario&a=edit&id=<?= $c['id'] ?>">Editar</a>
          <a href="index.php?c=comentario&a=delete&id=<?= $c['id'] ?>"
             onclick="return confirm('¿Eliminar este comentario?');" class="enlace-peligro">Eliminar</a>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($comentarios)): ?><tr><td colspan="7">No hay comentarios todavía.</td></tr><?php endif; ?>
    </tbody>
  </table>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
