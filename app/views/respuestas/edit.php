<?php require __DIR__ . '/../layout/header.php'; ?>
<section class="crud">
  <h2>Editar respuesta</h2>
  <?php if (!empty($errores)): ?>
    <div class="alerta-error"><ul><?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul></div>
  <?php endif; ?>
  <form method="POST" action="index.php?c=respuesta&a=update" class="formulario" data-validar>
    <input type="hidden" name="id" value="<?= $respuesta['id'] ?>">
    <label for="comentario_id">Comentario</label>
    <select id="comentario_id" name="comentario_id" required>
      <?php foreach ($comentarios as $c): ?>
        <option value="<?= $c['id'] ?>" <?= $c['id'] == $respuesta['comentario_id'] ? 'selected' : '' ?>>
          <?= htmlspecialchars($c['nombre']) ?>: <?= htmlspecialchars(mb_substr($c['mensaje'], 0, 40)) ?>...
        </option>
      <?php endforeach; ?>
    </select>
    <label for="mensaje">Respuesta</label>
    <textarea id="mensaje" name="mensaje" required minlength="3"><?= htmlspecialchars($respuesta['mensaje']) ?></textarea>
    <button type="submit">Actualizar</button>
  </form>
</section>
<?php require __DIR__ . '/../layout/footer.php'; ?>
