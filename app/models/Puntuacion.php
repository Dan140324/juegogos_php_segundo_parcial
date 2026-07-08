<?php
require_once __DIR__ . '/Model.php';

class Puntuacion extends Model
{
    protected string $table = 'puntuaciones';

    /** Puntuaciones con nombre de usuario y de juego (para mostrar en la tabla) */
    public function allConDetalle(): array
    {
        $sql = "SELECT p.*, u.nombre AS usuario_nombre, j.nombre AS juego_nombre
                FROM puntuaciones p
                JOIN usuarios u ON p.usuario_id = u.id
                JOIN juegos j ON p.juego_id = j.id
                ORDER BY p.puntaje DESC";
        return $this->pdo->query($sql)->fetchAll();
    }
}
