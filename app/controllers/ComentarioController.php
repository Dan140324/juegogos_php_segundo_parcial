<?php
require_once __DIR__ . '/../models/Comentario.php';
require_once __DIR__ . '/../models/Juego.php';

class ComentarioController
{
    private Comentario $model;

    public function __construct()
    {
        $this->model = new Comentario();
    }

    public function index(): void
    {
        $comentarios = $this->model->allConDetalle();
        require __DIR__ . '/../views/comentarios/index.php';
    }

    public function create(): void
    {
        $juegos = (new Juego())->all('nombre ASC');
        $errores = [];
        require __DIR__ . '/../views/comentarios/create.php';
    }

    public function store(): void
    {
        $errores = $this->validar($_POST);
        if (!empty($errores)) {
            $juegos = (new Juego())->all('nombre ASC');
            require __DIR__ . '/../views/comentarios/create.php';
            return;
        }

        $this->model->create([
            'juego_id' => !empty($_POST['juego_id']) ? (int) $_POST['juego_id'] : null,
            'nombre'   => trim($_POST['nombre']),
            'correo'   => trim($_POST['correo']),
            'mensaje'  => trim($_POST['mensaje']),
        ]);

        header('Location: index.php?c=comentario&a=index');
        exit;
    }

    public function edit(): void
    {
        $comentario = $this->model->find((int) $_GET['id']);
        if (!$comentario) {
            echo 'Comentario no encontrado.';
            return;
        }
        $juegos = (new Juego())->all('nombre ASC');
        $errores = [];
        require __DIR__ . '/../views/comentarios/edit.php';
    }

    public function update(): void
    {
        $id = (int) $_POST['id'];
        $errores = $this->validar($_POST);

        if (!empty($errores)) {
            $comentario = $this->model->find($id);
            $juegos = (new Juego())->all('nombre ASC');
            require __DIR__ . '/../views/comentarios/edit.php';
            return;
        }

        $this->model->update($id, [
            'juego_id' => !empty($_POST['juego_id']) ? (int) $_POST['juego_id'] : null,
            'nombre'   => trim($_POST['nombre']),
            'correo'   => trim($_POST['correo']),
            'mensaje'  => trim($_POST['mensaje']),
        ]);

        header('Location: index.php?c=comentario&a=index');
        exit;
    }

    public function delete(): void
    {
        $this->model->delete((int) $_GET['id']);
        header('Location: index.php?c=comentario&a=index');
        exit;
    }

    private function validar(array $data): array
    {
        $errores = [];
        if (trim($data['nombre'] ?? '') === '') $errores[] = 'El nombre es obligatorio.';
        if (trim($data['correo'] ?? '') === '' || !filter_var($data['correo'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El correo no es válido.';
        }
        if (trim($data['mensaje'] ?? '') === '') $errores[] = 'El mensaje no puede estar vacío.';
        return $errores;
    }
}
