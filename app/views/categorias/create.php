<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="crud">
  <h2>Nueva categoría</h2>
  <?php if (!empty($errores)): ?>
    <div class="alerta-error"><ul><?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>
  <form method="POST" action="index.php?c=categoria&a=store" class="formulario" data-validar>
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" required minlength="2" value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
    <label for="descripcion">Descripción</label>
    <textarea id="descripcion" name="descripcion"><?= htmlspecialchars($_POST['descripcion'] ?? '') ?></textarea>
    <button type="submit">Guardar</button>
  </form>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
