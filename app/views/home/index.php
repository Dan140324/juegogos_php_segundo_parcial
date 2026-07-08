<?php require __DIR__ . '/../layout/header.php'; ?>

<section class="bienvenida">
  <h2>Panel de administración</h2>
  <p>Gestiona las entidades del sistema. Cada módulo permite Crear, Ver, Editar y Eliminar registros.</p>
</section>

<section class="tarjetas">
  <div class="tarjeta">
    <h3>Categorías</h3>
    <p>Agrupan los juegos disponibles.</p>
    <a class="boton" href="index.php?c=categoria&a=index">Gestionar</a>
  </div>
  <div class="tarjeta">
    <h3>Juegos</h3>
    <p>Catálogo de juegos (Snake, Tres en Raya, etc.).</p>
    <a class="boton" href="index.php?c=juego&a=index">Gestionar</a>
  </div>
  <div class="tarjeta">
    <h3>Usuarios</h3>
    <p>Jugadores registrados.</p>
    <a class="boton" href="index.php?c=usuario&a=index">Gestionar</a>
  </div>
  <div class="tarjeta">
    <h3>Puntuaciones</h3>
    <p>Puntajes obtenidos por usuario y juego.</p>
    <a class="boton" href="index.php?c=puntuacion&a=index">Gestionar</a>
  </div>
  <div class="tarjeta">
    <h3>Comentarios</h3>
    <p>Mensajes enviados desde el formulario de contacto.</p>
    <a class="boton" href="index.php?c=comentario&a=index">Gestionar</a>
  </div>
  <div class="tarjeta">
    <h3>Respuestas</h3>
    <p>Respuestas del administrador a los comentarios.</p>
    <a class="boton" href="index.php?c=respuesta&a=index">Gestionar</a>
  </div>
</section>

<?php require __DIR__ . '/../layout/footer.php'; ?>
