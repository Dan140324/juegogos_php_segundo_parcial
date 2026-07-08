<?php require __DIR__ . '/../layout/header.php'; ?>

<section class="crud">
  <div class="crud-encabezado">
    <h2>Usuarios</h2>
    <a class="boton" href="index.php?c=usuario&a=create">+ Nuevo usuario</a>
  </div>

  <table class="tabla">
    <thead>
      <tr><th>ID</th><th>Nombre</th><th>Correo</th><th>Registrado</th><th>Acciones</th></tr>
    </thead>
    <tbody>
      <?php foreach ($usuarios as $u): ?>
      <tr>
        <td><?= htmlspecialchars($u['id']) ?></td>
        <td><?= htmlspecialchars($u['nombre']) ?></td>
        <td><?= htmlspecialchars($u['correo']) ?></td>
        <td><?= htmlspecialchars($u['fecha_registro']) ?></td>
        <td>
          <a href="index.php?c=usuario&a=edit&id=<?= $u['id'] ?>">Editar</a>
          <a href="index.php?c=usuario&a=delete&id=<?= $u['id'] ?>"
             onclick="return confirm('¿Eliminar este usuario?');" class="enlace-peligro">Eliminar</a>
        </td>
      </tr>
      <?php endforeach; ?>
      <?php if (empty($usuarios)): ?>
      <tr><td colspan="5">No hay usuarios registrados todavía.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
