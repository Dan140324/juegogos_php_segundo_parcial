<?php
require_once __DIR__ . '/../models/Puntuacion.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Juego.php';

class PuntuacionController
{
    private Puntuacion $model;

    public function __construct()
    {
        $this->model = new Puntuacion();
    }

    public function index(): void
    {
        $puntuaciones = $this->model->allConDetalle();
        require __DIR__ . '/../views/puntuaciones/index.php';
    }

    public function create(): void
    {
        $usuarios = (new Usuario())->all('nombre ASC');
        $juegos   = (new Juego())->all('nombre ASC');
        $errores  = [];
        require __DIR__ . '/../views/puntuaciones/create.php';
    }

    public function store(): void
    {
        $errores = $this->validar($_POST);

        if (!empty($errores)) {
            $usuarios = (new Usuario())->all('nombre ASC');
            $juegos   = (new Juego())->all('nombre ASC');
            require __DIR__ . '/../views/puntuaciones/create.php';
            return;
        }

        $this->model->create([
            'usuario_id' => (int) $_POST['usuario_id'],
            'juego_id'   => (int) $_POST['juego_id'],
            'puntaje'    => (int) $_POST['puntaje'],
        ]);

        header('Location: index.php?c=puntuacion&a=index');
        exit;
    }

    public function edit(): void
    {
        $puntuacion = $this->model->find((int) $_GET['id']);
        if (!$puntuacion) {
            echo 'Puntuación no encontrada.';
            return;
        }
        $usuarios = (new Usuario())->all('nombre ASC');
        $juegos   = (new Juego())->all('nombre ASC');
        $errores  = [];
        require __DIR__ . '/../views/puntuaciones/edit.php';
    }

    public function update(): void
    {
        $id = (int) $_POST['id'];
        $errores = $this->validar($_POST);

        if (!empty($errores)) {
            $puntuacion = $this->model->find($id);
            $usuarios = (new Usuario())->all('nombre ASC');
            $juegos   = (new Juego())->all('nombre ASC');
            require __DIR__ . '/../views/puntuaciones/edit.php';
            return;
        }

        $this->model->update($id, [
            'usuario_id' => (int) $_POST['usuario_id'],
            'juego_id'   => (int) $_POST['juego_id'],
            'puntaje'    => (int) $_POST['puntaje'],
        ]);

        header('Location: index.php?c=puntuacion&a=index');
        exit;
    }

    public function delete(): void
    {
        $this->model->delete((int) $_GET['id']);
        header('Location: index.php?c=puntuacion&a=index');
        exit;
    }

    private function validar(array $data): array
    {
        $errores = [];
        if (empty($data['usuario_id'])) $errores[] = 'Debe seleccionar un usuario.';
        if (empty($data['juego_id']))   $errores[] = 'Debe seleccionar un juego.';
        if (!isset($data['puntaje']) || !is_numeric($data['puntaje']) || (int)$data['puntaje'] < 0) {
            $errores[] = 'El puntaje debe ser un número mayor o igual a 0.';
        }
        return $errores;
    }
}
