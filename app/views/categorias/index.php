<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="crud">
  <div class="crud-encabezado">
    <h2>Categorías</h2>
    <a class="boton" href="index.php?c=categoria&a=create">+ Nueva categoría</a>
  </div>
  <table class="tabla">
    <thead><tr><th>ID</th><th>Nombre</th><th>Descripción</th><th>Acciones</th></tr></thead>
    <tbody>
      <?php foreach ($categorias as $c): ?>
      <tr>
        <td><?= $c['id'] ?></td>
        <td><?= htmlspecialchars($c['nombre']) ?></td>
        <td><?= htmlspecialchars($c['descripcion']) ?></td>
        <td>
          <a href="index.php?c=categoria&a=edit&id=<?= $c['id'] ?>">Editar</a>
          <a href="index.php?c=categoria&a=delete&id=<?= $c['id'] ?>"
             onclick="return confirm('¿Eliminar esta categoría? Se eliminarán también sus juegos.');" class="enlace-peligro">Eliminar</a>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($categorias)): ?><tr><td colspan="4">No hay categorías todavía.</td></tr><?php endif; ?>
    </tbody>
  </table>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
