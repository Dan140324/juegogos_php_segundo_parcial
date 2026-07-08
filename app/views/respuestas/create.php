<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="crud">
  <h2>Nueva respuesta</h2>
  <?php if (!empty($errores)): ?>
    <div class="alerta-error"><ul><?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>
  <form method="POST" action="index.php?c=respuesta&a=store" class="formulario" data-validar>
    <label for="comentario_id">Comentario a responder</label>
    <select id="comentario_id" name="comentario_id" required>
      <option value="">-- Selecciona --</option>
      <?php foreach ($comentarios as $c): ?>
        <option value="<?= $c['id'] ?>"><?= htmlspecialchars($c['nombre']) ?>: <?= htmlspecialchars(mb_substr($c['mensaje'], 0, 40)) ?>...</option>
      <?php endforeach; ?>
    </select>
    <label for="mensaje">Respuesta</label>
    <textarea id="mensaje" name="mensaje" required minlength="3"><?= htmlspecialchars($_POST['mensaje'] ?? '') ?></textarea>
    <button type="submit">Guardar</button>
  </form>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
