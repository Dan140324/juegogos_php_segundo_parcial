<?php require __DIR__ . '/../layout/header.php'; ?>

<section class="crud">
  <h2>Editar puntuación</h2>

  <?php if (!empty($errores)): ?>
    <div class="alerta-error">
      <ul><?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <form method="POST" action="index.php?c=puntuacion&a=update" class="formulario" data-validar>
    <input type="hidden" name="id" value="<?= $puntuacion['id'] ?>">

    <label for="usuario_id">Usuario</label>
    <select id="usuario_id" name="usuario_id" required>
      <?php foreach ($usuarios as $u): ?>
        <option value="<?= $u['id'] ?>" <?= $u['id'] == $puntuacion['usuario_id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($u['nombre']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label for="juego_id">Juego</label>
    <select id="juego_id" name="juego_id" required>
      <?php foreach ($juegos as $j): ?>
        <option value="<?= $j['id'] ?>" <?= $j['id'] == $puntuacion['juego_id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($j['nombre']) ?>
        </option>
      <?php endforeach; ?>
    </select>

    <label for="puntaje">Puntaje</label>
    <input type="number" id="puntaje" name="puntaje" required min="0" value="<?= $puntuacion['puntaje'] ?>">

    <button type="submit">Actualizar</button>
  </form>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
