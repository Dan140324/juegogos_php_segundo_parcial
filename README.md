# Juegogos - Proyecto PHP + MySQL (MVC)

Continuación del proyecto "Juegogos" del parcial anterior (Snake, Tres en Raya y
formulario de contacto), ahora convertido en una aplicación dinámica con PHP,
MySQL y patrón MVC.

## Módulos (CRUD) por integrante

| Integrante | Entidades | Relación |
|---|---|---|
| 1 | Usuarios / Puntuaciones | Un usuario tiene muchas puntuaciones |
| 2 | Categorías / Juegos | Una categoría agrupa muchos juegos |
| 3 | Comentarios / Respuestas | Un comentario tiene respuestas del admin |

## Estructura del proyecto

```
/public
  index.php        <- front controller (router)
  /css
  /js
  /juegos           <- Snake, Tres en Raya y assets originales del parcial 1
/app
  /controllers
  /models
  /views
/config
  database.php      <- conexión PDO
/database
  database.sql       <- script completo de la base de datos
```

## Requisitos

- PHP 8.0 o superior
- MySQL o MariaDB
- XAMPP / WAMP / Laragon (o similar) para desarrollo local

## Instalación y ejecución

1. Clonar el repositorio dentro de la carpeta de tu servidor local
   (por ejemplo `htdocs` en XAMPP):
   ```
   git clone <url-del-repo>
   ```

2. Crear la base de datos importando el script SQL:
   ```
   mysql -u root -p < database/database.sql
   ```
   O desde phpMyAdmin: crear la base `juegogos_db` e importar `database/database.sql`.

3. Revisar la configuración de conexión en `config/database.php`
   (usuario, contraseña, host) según tu entorno.

4. Levantar el servidor apuntando a la carpeta `/public`:
   ```
   php -S localhost:8000 -t public
   ```
   o accediendo vía `http://localhost/juegogos_php/public/` si usas XAMPP.

5. Abrir `http://localhost:8000/index.php` para el panel de administración,
   o `http://localhost:8000/juegos/index.html` para jugar.

## Flujo de trabajo en equipo (3 integrantes) con Git

1. Cada integrante trabaja en una rama propia con el nombre de su módulo:
   ```
   git checkout -b feature/usuarios-puntuaciones
   git checkout -b feature/categorias-juegos
   git checkout -b feature/comentarios-respuestas
   ```
2. Al terminar su CRUD, cada uno hace commit y push de su rama:
   ```
   git add .
   git commit -m "CRUD de usuarios y puntuaciones"
   git push origin feature/usuarios-puntuaciones
   ```
3. Se abre un Pull Request hacia `main` y los otros dos integrantes revisan
   antes de fusionar (evita que todos escriban sobre los mismos archivos
   a la vez, ya que cada módulo vive en sus propios `Model`/`Controller`/`View`).
4. `index.php`, `config/database.php` y `database/database.sql` son archivos
   compartidos: cualquier cambio ahí se coordina en el grupo para evitar
   conflictos de merge (agregar la tabla propia al `.sql` general, agregar
   la propia entrada al arreglo de `$controladoresDisponibles`, etc.).

## Validación

- **Frontend:** atributos HTML5 (`required`, `minlength`, `type="email"`, `min`)
  + `public/js/validaciones.js`, que revisa todos los formularios marcados
  con `data-validar` antes de enviarlos.
- **Backend:** cada controlador tiene un método `validar()` que revisa los
  datos con PHP antes de tocar la base de datos (nunca se confía solo en
  el frontend).

## Notas

- Las contraseñas se guardan con `password_hash()` (nunca en texto plano).
- Todas las consultas usan sentencias preparadas de PDO (protección contra
  inyección SQL).
- Se corrigió un enlace roto del proyecto original: `tresEnRaya.html` se
  renombró a `tresenraya.html` para que coincida con el `href` usado en
  `index.html` (en Windows no se nota, pero en un servidor Linux, como
  GitHub Pages o cualquier hosting real, el enlace fallaría por
  sensibilidad a mayúsculas).
