<?php
require_once __DIR__ . '/Model.php';

class Comentario extends Model
{
    protected string $table = 'comentarios';

    public function allConDetalle(): array
    {
        $sql = "SELECT c.*, j.nombre AS juego_nombre
                FROM comentarios c
                LEFT JOIN juegos j ON c.juego_id = j.id
                ORDER BY c.fecha DESC";
        return $this->pdo->query($sql)->fetchAll();
    }
}
