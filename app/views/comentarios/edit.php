<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="crud">
  <h2>Editar comentario</h2>
  <?php if (!empty($errores)): ?>
    <div class="alerta-error"><ul><?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>
  <form method="POST" action="index.php?c=comentario&a=update" class="formulario" data-validar>
    <input type="hidden" name="id" value="<?= $comentario['id'] ?>">
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" required minlength="2" value="<?= htmlspecialchars($comentario['nombre']) ?>">
    <label for="correo">Correo</label>
    <input type="email" id="correo" name="correo" required value="<?= htmlspecialchars($comentario['correo']) ?>">
    <label for="juego_id">Juego (opcional)</label>
    <select id="juego_id" name="juego_id">
      <option value="">-- Ninguno --</option>
      <?php foreach ($juegos as $j): ?>
        <option value="<?= $j['id'] ?>" <?= $j['id'] == $comentario['juego_id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($j['nombre']) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <label for="mensaje">Mensaje</label>
    <textarea id="mensaje" name="mensaje" required minlength="5"><?= htmlspecialchars($comentario['mensaje']) ?></textarea>
    <button type="submit">Actualizar</button>
  </form>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
