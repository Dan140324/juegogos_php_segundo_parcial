<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="crud">
  <h2>Editar juego</h2>
  <?php if (!empty($errores)): ?>
    <div class="alerta-error"><ul><?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>
  <form method="POST" action="index.php?c=juego&a=update" class="formulario" data-validar>
    <input type="hidden" name="id" value="<?= $juego['id'] ?>">
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" required minlength="2" value="<?= htmlspecialchars($juego['nombre']) ?>">
    <label for="descripcion">Descripción</label>
    <textarea id="descripcion" name="descripcion"><?= htmlspecialchars($juego['descripcion']) ?></textarea>
    <label for="categoria_id">Categoría</label>
    <select id="categoria_id" name="categoria_id" required>
      <?php foreach ($categorias as $c): ?>
        <option value="<?= $c['id'] ?>" <?= $c['id'] == $juego['categoria_id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($c['nombre']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <label for="archivo_html">Archivo HTML</label>
    <input type="text" id="archivo_html" name="archivo_html" value="<?= htmlspecialchars($juego['archivo_html']) ?>">
    <button type="submit">Actualizar</button>
  </form>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
