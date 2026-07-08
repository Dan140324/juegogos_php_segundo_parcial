<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="crud">
  <div class="crud-encabezado">
    <h2>Respuestas</h2>
    <a class="boton" href="index.php?c=respuesta&a=create">+ Nueva respuesta</a>
  </div>
  <table class="tabla">
    <thead><tr><th>ID</th><th>Comentario original</th><th>Respuesta</th><th>Fecha</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php foreach ($respuestas as $r): ?>
      <tr>
        <td><?= $r['id'] ?></td>
        <td><strong><?= htmlspecialchars($r['comentario_autor']) ?>:</strong> <?= htmlspecialchars($r['comentario_mensaje']) ?></td>
        <td><?= htmlspecialchars($r['mensaje']) ?></td>
        <td><?= htmlspecialchars($r['fecha']) ?></td>
        <td>
          <a href="index.php?c=respuesta&a=edit&id=<?= $r['id'] ?>">Editar</a>
          <a href="index.php?c=respuesta&a=delete&id=<?= $r['id'] ?>"
             onclick="return confirm('¿Eliminar esta respuesta?');" class="enlace-peligro">Eliminar</a>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($respuestas)): ?><tr><td colspan="5">No hay respuestas todavía.</td></tr><?php endif; ?>
    </tbody>
  </table>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
