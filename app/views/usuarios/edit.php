<?php require __DIR__ . '/../layout/header.php'; ?>

<section class="crud">
  <h2>Editar usuario</h2>

  <?php if (!empty($errores)): ?>
    <div class="alerta-error">
      <ul><?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <form method="POST" action="index.php?c=usuario&a=update" class="formulario" data-validar>
    <input type="hidden" name="id" value="<?= htmlspecialchars($usuario['id']) ?>">

    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" required minlength="2"
           value="<?= htmlspecialchars($usuario['nombre']) ?>">

    <label for="correo">Correo</label>
    <input type="email" id="correo" name="correo" required
           value="<?= htmlspecialchars($usuario['correo']) ?>">

    <label for="password">Nueva contraseña (dejar vacío para mantener la actual)</label>
    <input type="password" id="password" name="password" minlength="6">

    <button type="submit">Actualizar</button>
  </form>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
