<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="crud">
  <div class="crud-encabezado">
    <h2>Juegos</h2>
    <a class="boton" href="index.php?c=juego&a=create">+ Nuevo juego</a>
  </div>
  <table class="tabla">
    <thead><tr><th>ID</th><th>Nombre</th><th>Categoría</th><th>Archivo</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php foreach ($juegos as $j): ?>
      <tr>
        <td><?= $j['id'] ?></td>
        <td><?= htmlspecialchars($j['nombre']) ?></td>
        <td><?= htmlspecialchars($j['categoria_nombre']) ?></td>
        <td><?= htmlspecialchars($j['archivo_html']) ?></td>
        <td>
          <a href="index.php?c=juego&a=edit&id=<?= $j['id'] ?>">Editar</a>
          <a href="index.php?c=juego&a=delete&id=<?= $j['id'] ?>"
             onclick="return confirm('¿Eliminar este juego?');" class="enlace-peligro">Eliminar</a>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($juegos)): ?><tr><td colspan="5">No hay juegos todavía.</td></tr><?php endif; ?>
    </tbody>
  </table>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
