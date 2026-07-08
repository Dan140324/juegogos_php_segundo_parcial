<?php
require_once __DIR__ . '/../models/Respuesta.php';
require_once __DIR__ . '/../models/Comentario.php';

class RespuestaController
{
    private Respuesta $model;

    public function __construct()
    {
        $this->model = new Respuesta();
    }

    public function index(): void
    {
        $respuestas = $this->model->allConDetalle();
        require __DIR__ . '/../views/respuestas/index.php';
    }

    public function create(): void
    {
        $comentarios = (new Comentario())->all();
        $errores = [];
        require __DIR__ . '/../views/respuestas/create.php';
    }

    public function store(): void
    {
        $errores = $this->validar($_POST);
        if (!empty($errores)) {
            $comentarios = (new Comentario())->all();
            require __DIR__ . '/../views/respuestas/create.php';
            return;
        }

        $this->model->create([
            'comentario_id' => (int) $_POST['comentario_id'],
            'mensaje'       => trim($_POST['mensaje']),
        ]);

        header('Location: index.php?c=respuesta&a=index');
        exit;
    }

    public function edit(): void
    {
        $respuesta = $this->model->find((int) $_GET['id']);
        if (!$respuesta) {
            echo 'Respuesta no encontrada.';
            return;
        }
        $comentarios = (new Comentario())->all();
        $errores = [];
        require __DIR__ . '/../views/respuestas/edit.php';
    }

    public function update(): void
    {
        $id = (int) $_POST['id'];
        $errores = $this->validar($_POST);

        if (!empty($errores)) {
            $respuesta = $this->model->find($id);
            $comentarios = (new Comentario())->all();
            require __DIR__ . '/../views/respuestas/edit.php';
            return;
        }

        $this->model->update($id, [
            'comentario_id' => (int) $_POST['comentario_id'],
            'mensaje'       => trim($_POST['mensaje']),
        ]);

        header('Location: index.php?c=respuesta&a=index');
        exit;
    }

    public function delete(): void
    {
        $this->model->delete((int) $_GET['id']);
        header('Location: index.php?c=respuesta&a=index');
        exit;
    }

    private function validar(array $data): array
    {
        $errores = [];
        if (empty($data['comentario_id'])) $errores[] = 'Debe seleccionar el comentario a responder.';
        if (trim($data['mensaje'] ?? '') === '') $errores[] = 'La respuesta no puede estar vacía.';
        return $errores;
    }
}
