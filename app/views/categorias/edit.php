<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="crud">
  <h2>Editar categoría</h2>
  <?php if (!empty($errores)): ?>
    <div class="alerta-error"><ul><?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>
  <form method="POST" action="index.php?c=categoria&a=update" class="formulario" data-validar>
    <input type="hidden" name="id" value="<?= $categoria['id'] ?>">
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" required minlength="2" value="<?= htmlspecialchars($categoria['nombre']) ?>">
    <label for="descripcion">Descripción</label>
    <textarea id="descripcion" name="descripcion"><?= htmlspecialchars($categoria['descripcion']) ?></textarea>
    <button type="submit">Actualizar</button>
  </form>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
