<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="crud">
  <h2>Nuevo comentario</h2>
  <?php if (!empty($errores)): ?>
    <div class="alerta-error"><ul><?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>
  <form method="POST" action="index.php?c=comentario&a=store" class="formulario" data-validar>
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" required minlength="2" value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">
    <label for="correo">Correo</label>
    <input type="email" id="correo" name="correo" required value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>">
    <label for="juego_id">Juego (opcional)</label>
    <select id="juego_id" name="juego_id">
      <option value="">-- Ninguno --</option>
      <?php foreach ($juegos as $j): ?>
        <option value="<?= $j['id'] ?>"><?= htmlspecialchars($j['nombre']) ?></option>
      <?php endforeach; ?>
    </select>
    <label for="mensaje">Mensaje</label>
    <textarea id="mensaje" name="mensaje" required minlength="5"><?= htmlspecialchars($_POST['mensaje'] ?? '') ?></textarea>
    <button type="submit">Enviar</button>
  </form>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
