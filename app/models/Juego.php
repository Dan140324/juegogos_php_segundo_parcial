<?php
require_once __DIR__ . '/Model.php';

class Juego extends Model
{
    protected string $table = 'juegos';

    /** Juegos con el nombre de su categoría */
    public function allConDetalle(): array
    {
        $sql = "SELECT j.*, c.nombre AS categoria_nombre
                FROM juegos j
                JOIN categorias c ON j.categoria_id = c.id
                ORDER BY j.id DESC";
        return $this->pdo->query($sql)->fetchAll();
    }
}
