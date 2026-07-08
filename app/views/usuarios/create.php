<?php require __DIR__ . '/../layout/header.php'; ?>

<section class="crud">
  <h2>Nuevo usuario</h2>

  <?php if (!empty($errores)): ?>
    <div class="alerta-error">
      <ul><?php foreach ($errores as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
    </div>
  <?php endif; ?>

  <form method="POST" action="index.php?c=usuario&a=store" class="formulario" data-validar>
    <label for="nombre">Nombre</label>
    <input type="text" id="nombre" name="nombre" required minlength="2"
           value="<?= htmlspecialchars($_POST['nombre'] ?? '') ?>">

    <label for="correo">Correo</label>
    <input type="email" id="correo" name="correo" required
           value="<?= htmlspecialchars($_POST['correo'] ?? '') ?>">

    <label for="password">Contraseña</label>
    <input type="password" id="password" name="password" required minlength="6">

    <button type="submit">Guardar</button>
  </form>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
