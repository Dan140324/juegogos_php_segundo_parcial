<?php
/**
 * Front controller: todas las peticiones pasan por aquí.
 * Uso: index.php?c=usuario&a=index
 *   c = controlador (sin la palabra "Controller")
 *   a = acción/método a ejecutar
 */

$controladoresDisponibles = [
    'usuario'     => 'UsuarioController',
    'puntuacion'  => 'PuntuacionController',
    'categoria'   => 'CategoriaController',
    'juego'       => 'JuegoController',
    'comentario'  => 'ComentarioController',
    'respuesta'   => 'RespuestaController',
];

$c = $_GET['c'] ?? null;
$a = $_GET['a'] ?? 'index';

// Sin controlador -> panel principal
if (!$c) {
    require __DIR__ . '/../app/views/home/index.php';
    exit;
}

if (!array_key_exists($c, $controladoresDisponibles)) {
    http_response_code(404);
    echo 'Controlador no encontrado.';
    exit;
}

$nombreClase = $controladoresDisponibles[$c];
require_once __DIR__ . "/../app/controllers/{$nombreClase}.php";

$controlador = new $nombreClase();

if (!method_exists($controlador, $a)) {
    http_response_code(404);
    echo 'Acción no encontrada.';
    exit;
}

$controlador->$a();
