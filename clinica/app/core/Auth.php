<?php

class Auth {

    public static function login(string $email, string $senha, bool $lembrar = false): bool {
        require_once __DIR__ . '/../models/Usuario.php';
        $usuario = (new Usuario())->buscarPorEmail($email);

        if ($usuario && password_verify($senha, $usuario['senha'])) {

            $_SESSION['usuario'] = [
                'id'    => (int)$usuario['id'],
                'nome'  => $usuario['nome'],
                'email' => $usuario['email'],
                'tipo'  => $usuario['tipo'],
            ];

            setcookie('ultimo_acesso', date('d/m/Y H:i:s'), time() + 60*60*24*30, '/');

            if ($lembrar) {
                setcookie('lembrar_email', $email, time() + 60*60*24*30, '/');
            } else {

                if (isset($_COOKIE['lembrar_email'])) {
                    setcookie('lembrar_email', '', time() - 3600, '/');
                }
            }
            return true;
        }
        return false;
    }

    public static function logout(): void {
        unset($_SESSION['usuario']);
        session_destroy();
    }

    public static function logado(): bool {
        return isset($_SESSION['usuario']);
    }

    public static function usuario(): ?array {
        return $_SESSION['usuario'] ?? null;
    }

    public static function tipo(): ?string {
        return $_SESSION['usuario']['tipo'] ?? null;
    }

    public static function exigirLogin(): void {
        if (!self::logado()) {
            header('Location: index.php?r=auth/login');
            exit;
        }
    }

    public static function exigirAdmin(): void {
        self::exigirLogin();
        if (self::tipo() !== 'admin') {
            http_response_code(403);
            die('Acesso restrito a administradores.');
        }
    }
}
