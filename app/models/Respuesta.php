<?php
require_once __DIR__ . '/Model.php';

class Respuesta extends Model
{
    protected string $table = 'respuestas';

    public function allConDetalle(): array
    {
        $sql = "SELECT r.*, c.nombre AS comentario_autor, c.mensaje AS comentario_mensaje
                FROM respuestas r
                JOIN comentarios c ON r.comentario_id = c.id
                ORDER BY r.fecha DESC";
        return $this->pdo->query($sql)->fetchAll();
    }
}
