<?php
require_once __DIR__ . '/../models/Categoria.php';

class CategoriaController
{
    private Categoria $model;

    public function __construct()
    {
        $this->model = new Categoria();
    }

    public function index(): void
    {
        $categorias = $this->model->all();
        require __DIR__ . '/../views/categorias/index.php';
    }

    public function create(): void
    {
        $errores = [];
        require __DIR__ . '/../views/categorias/create.php';
    }

    public function store(): void
    {
        $errores = $this->validar($_POST);
        if (!empty($errores)) {
            require __DIR__ . '/../views/categorias/create.php';
            return;
        }

        $this->model->create([
            'nombre'      => trim($_POST['nombre']),
            'descripcion' => trim($_POST['descripcion']),
        ]);

        header('Location: index.php?c=categoria&a=index');
        exit;
    }

    public function edit(): void
    {
        $categoria = $this->model->find((int) $_GET['id']);
        if (!$categoria) {
            echo 'Categoría no encontrada.';
            return;
        }
        $errores = [];
        require __DIR__ . '/../views/categorias/edit.php';
    }

    public function update(): void
    {
        $id = (int) $_POST['id'];
        $errores = $this->validar($_POST);

        if (!empty($errores)) {
            $categoria = $this->model->find($id);
            require __DIR__ . '/../views/categorias/edit.php';
            return;
        }

        $this->model->update($id, [
            'nombre'      => trim($_POST['nombre']),
            'descripcion' => trim($_POST['descripcion']),
        ]);

        header('Location: index.php?c=categoria&a=index');
        exit;
    }

    public function delete(): void
    {
        $this->model->delete((int) $_GET['id']);
        header('Location: index.php?c=categoria&a=index');
        exit;
    }

    private function validar(array $data): array
    {
        $errores = [];
        if (trim($data['nombre'] ?? '') === '') {
            $errores[] = 'El nombre de la categoría es obligatorio.';
        }
        return $errores;
    }
}
