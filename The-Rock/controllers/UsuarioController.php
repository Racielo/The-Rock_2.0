<?php
require_once 'models/UsuarioModel.php';

class UsuarioController {
    private $modelo;

    public function __construct($conexion) {
        $this->modelo = new UsuarioModel($conexion);
    }

    public function index(): void {
        $todos = $this->modelo->listar();
        $usuarios = array_values(array_filter($todos, fn($u) => $u['rol'] !== 'admin'));
        include 'views/usuarios.php';
    }

    public function verificar() {
        if (session_status() == PHP_SESSION_NONE) session_start();

        $correo = trim($_POST['correo']   ?? '');
        $pass   = trim($_POST['password'] ?? '');

        if (empty($correo)) {
            $_SESSION['error_correo'] = 'Ingresa tu correo.';
            header("Location: ?menu=login");
            exit;
        }

        if (empty($pass)) {
            $_SESSION['error_password'] = 'Ingresa tu contraseña.';
            header("Location: ?menu=login");
            exit;
        }

        $usuario = $this->modelo->buscarPorCorreo($correo);

        if (!$usuario) {
            $_SESSION['error_correo'] = 'Correo incorrecto.';
            header("Location: ?menu=login");
            exit;
        }

        $usuarioVerificado = $this->modelo->verificar($correo, $pass);

        if (!$usuarioVerificado) {
            $_SESSION['error_password'] = 'Contraseña incorrecta.';
            header("Location: ?menu=login");
            exit;
        }

        if ($usuarioVerificado['estado'] != 'Activo') {
            $_SESSION['error_correo'] = 'Tu cuenta está inactiva.';
            header("Location: ?menu=login");
            exit;
        }

        $_SESSION['usuario'] = $usuarioVerificado['nombre'];
        $_SESSION['rol']     = $usuarioVerificado['rol'];
        header("Location: ?menu=home");
        exit;
    }

    public function crear(): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $correo = $_POST['correo'] ?? '';
            $pass   = $_POST['pass']   ?? '';
            $rol    = "usuario";
            $estado = "Activo";

            if (!empty($nombre) && filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                $this->modelo->guardar($nombre, $correo, $pass, $rol, $estado);
            }

            header("Location: ?menu=usuarios");
            exit;
        }
    }

    public function borrar($id): void {
        if ($id) {
            $objetivo = $this->modelo->obtenerPorId($id);
            // Evita borrar al admin aunque se manipule la URL
            if ($objetivo && $objetivo['rol'] !== 'admin') {
                $this->modelo->eliminar($id);
            }
        }
        header("Location: ?menu=usuarios");
        exit;
    }

    public function editar(int $id): void {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $nombre = $_POST['nombre'] ?? '';
            $correo = $_POST['email']  ?? '';
            $estado = $_POST['estado'] ?? '';

            // Evita editar al admin aunque se manipule la URL
            $objetivo = $this->modelo->obtenerPorId($id);
            if ($objetivo && $objetivo['rol'] !== 'admin') {
                if (!empty($nombre) && filter_var($correo, FILTER_VALIDATE_EMAIL)) {
                    $this->modelo->actualizar($id, $nombre, $correo, $estado);
                }
            }

            header("Location: ?menu=usuarios");
            exit;
        }

        $usuario = $this->modelo->obtenerPorId($id);

        if (!$usuario) {
            echo "Usuario no encontrado";
            exit;
        }

        // Evita que se abra la vista de edición para el admin
        if ($usuario['rol'] === 'admin') {
            header("Location: ?menu=usuarios");
            exit;
        }

        include 'views/editUsuario.php';
    }

    public function buscarPorCorreo($correo) {
        return $this->modelo->buscarPorCorreo($correo);
    }

    public function registrarPublico($nombre, $correo, $password) {
        return $this->modelo->guardar($nombre, $correo, $password, 'usuario', 'Activo');
    }

    public function actualizarPerfil($nombre, $correo, $pass, $nombreActual) {
        return $this->modelo->actualizarPerfil($nombre, $correo, $pass, $nombreActual);
    }

}
?>