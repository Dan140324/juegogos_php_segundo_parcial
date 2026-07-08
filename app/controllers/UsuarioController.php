<?php
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController
{
    private Usuario $model;

    public function __construct()
    {
        $this->model = new Usuario();
    }

    public function index(): void
    {
        $usuarios = $this->model->all();
        require __DIR__ . '/../views/usuarios/index.php';
    }

    public function create(): void
    {
        $errores = [];
        require __DIR__ . '/../views/usuarios/create.php';
    }

    public function store(): void
    {
        $errores = $this->validar($_POST, true);

        if (!empty($errores)) {
            require __DIR__ . '/../views/usuarios/create.php';
            return;
        }

        $this->model->create([
            'nombre'   => trim($_POST['nombre']),
            'correo'   => trim($_POST['correo']),
            'password' => password_hash($_POST['password'], PASSWORD_DEFAULT),
        ]);

        header('Location: index.php?c=usuario&a=index');
        exit;
    }

    public function edit(): void
    {
        $usuario = $this->model->find((int) $_GET['id']);
        if (!$usuario) {
            echo 'Usuario no encontrado.';
            return;
        }
        $errores = [];
        require __DIR__ . '/../views/usuarios/edit.php';
    }

    public function update(): void
    {
        $id = (int) $_POST['id'];
        $errores = $this->validar($_POST, false);

        if (!empty($errores)) {
            $usuario = $this->model->find($id);
            require __DIR__ . '/../views/usuarios/edit.php';
            return;
        }

        $data = [
            'nombre' => trim($_POST['nombre']),
            'correo' => trim($_POST['correo']),
        ];
        if (!empty($_POST['password'])) {
            $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
        }

        $this->model->update($id, $data);
        header('Location: index.php?c=usuario&a=index');
        exit;
    }

    public function delete(): void
    {
        $this->model->delete((int) $_GET['id']);
        header('Location: index.php?c=usuario&a=index');
        exit;
    }

    private function validar(array $data, bool $requierePassword): array
    {
        $errores = [];

        if (trim($data['nombre'] ?? '') === '') {
            $errores[] = 'El nombre es obligatorio.';
        }
        if (trim($data['correo'] ?? '') === '' || !filter_var($data['correo'], FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'El correo no es válido.';
        }
        if ($requierePassword && strlen($data['password'] ?? '') < 6) {
            $errores[] = 'La contraseña debe tener al menos 6 caracteres.';
        }

        return $errores;
    }
}
