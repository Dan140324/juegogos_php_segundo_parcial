<?php
require_once __DIR__ . '/../models/Juego.php';
require_once __DIR__ . '/../models/Categoria.php';

class JuegoController
{
    private Juego $model;

    public function __construct()
    {
        $this->model = new Juego();
    }

    public function index(): void
    {
        $juegos = $this->model->allConDetalle();
        require __DIR__ . '/../views/juegos/index.php';
    }

    public function create(): void
    {
        $categorias = (new Categoria())->all('nombre ASC');
        $errores = [];
        require __DIR__ . '/../views/juegos/create.php';
    }

    public function store(): void
    {
        $errores = $this->validar($_POST);
        if (!empty($errores)) {
            $categorias = (new Categoria())->all('nombre ASC');
            require __DIR__ . '/../views/juegos/create.php';
            return;
        }

        $this->model->create([
            'nombre'       => trim($_POST['nombre']),
            'descripcion'  => trim($_POST['descripcion']),
            'categoria_id' => (int) $_POST['categoria_id'],
            'archivo_html' => trim($_POST['archivo_html']),
        ]);

        header('Location: index.php?c=juego&a=index');
        exit;
    }

    public function edit(): void
    {
        $juego = $this->model->find((int) $_GET['id']);
        if (!$juego) {
            echo 'Juego no encontrado.';
            return;
        }
        $categorias = (new Categoria())->all('nombre ASC');
        $errores = [];
        require __DIR__ . '/../views/juegos/edit.php';
    }

    public function update(): void
    {
        $id = (int) $_POST['id'];
        $errores = $this->validar($_POST);

        if (!empty($errores)) {
            $juego = $this->model->find($id);
            $categorias = (new Categoria())->all('nombre ASC');
            require __DIR__ . '/../views/juegos/edit.php';
            return;
        }

        $this->model->update($id, [
            'nombre'       => trim($_POST['nombre']),
            'descripcion'  => trim($_POST['descripcion']),
            'categoria_id' => (int) $_POST['categoria_id'],
            'archivo_html' => trim($_POST['archivo_html']),
        ]);

        header('Location: index.php?c=juego&a=index');
        exit;
    }

    public function delete(): void
    {
        $this->model->delete((int) $_GET['id']);
        header('Location: index.php?c=juego&a=index');
        exit;
    }

    private function validar(array $data): array
    {
        $errores = [];
        if (trim($data['nombre'] ?? '') === '') $errores[] = 'El nombre del juego es obligatorio.';
        if (empty($data['categoria_id'])) $errores[] = 'Debe seleccionar una categoría.';
        return $errores;
    }
}
