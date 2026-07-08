<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="crud">
  <h2>Nuevo juego</h2>
  <?php if (!empty($errores)): ?>
    <div class="alerta-error"><ul><?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>
  <form method="POST" action="index.php?c=juego&a=store" class="formulario" data-validar>
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" required minlength="2" value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
    <label for="descripcion">Descripción</label>
    <textarea id="descripcion" name="descripcion"><?= htmlspecialchars($_POST['descripcion'] ?? '') ?></textarea>
    <label for="categoria_id">Categoría</label>
    <select id="categoria_id" name="categoria_id" required>
      <option value="">-- Selecciona --</option>
      <?php foreach ($categorias as $c): ?>
        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
      <?php endforeach; ?>
    </select>
    <label for="archivo_html">Archivo HTML (ej: snake.html)</label>
    <input type="text" id="archivo_html" name="archivo_html" value="<?= htmlspecialchars($_POST['archivo_html'] ?? '') ?>">
    <button type="submit">Guardar</button>
  </form>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
