<?php

class Csrf {

    public static function token(): string {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }

    public static function input(): string {
        $t = self::token();
        return '<input type="hidden" name="_csrf" value="' . htmlspecialchars($t) . '">';
    }

    public static function validar(): void {
        $enviado = $_POST['_csrf'] ?? '';
        $sessao  = $_SESSION['_csrf'] ?? '';

        if (!is_string($enviado) || !hash_equals($sessao, $enviado)) {
            http_response_code(403);
            die('Falha de validação CSRF. Recarregue o formulário e tente novamente.');
        }
    }
}
