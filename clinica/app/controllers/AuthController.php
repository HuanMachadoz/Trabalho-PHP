<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Csrf.php';
require_once __DIR__ . '/../models/Usuario.php';

class AuthController extends Controller {

    public function login(): void {
        $erro = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::validar();

            $email   = trim($_POST['email'] ?? '');
            $senha   = $_POST['senha'] ?? '';
            $lembrar = isset($_POST['lembrar']);

            if ($email === '' || $senha === '') {
                $erro = 'Preencha e-mail e senha.';
            } elseif (Auth::login($email, $senha, $lembrar)) {

                if (Auth::tipo() === 'admin') {
                    $this->redirect('admin');
                }
                $this->redirect('consulta/minhas');
            } else {
                $erro = 'Credenciais inválidas.';
            }
        }

        $emailLembrado = $_COOKIE['lembrar_email'] ?? '';

        $this->view('auth/login', [
            'erro'          => $erro,
            'emailLembrado' => $emailLembrado,
        ], 'Entrar');
    }

    public function registro(): void {
        $erro = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::validar();

            $nome  = trim($_POST['nome']  ?? '');
            $email = trim($_POST['email'] ?? '');
            $senha = $_POST['senha'] ?? '';

            if (strlen($nome) < 3)                                  $erro = 'Nome muito curto.';
            elseif (!filter_var($email, FILTER_VALIDATE_EMAIL))     $erro = 'E-mail inválido.';
            elseif (strlen($senha) < 6)                             $erro = 'Senha deve ter ao menos 6 caracteres.';
            else {
                $model = new Usuario();
                if ($model->buscarPorEmail($email)) {
                    $erro = 'Já existe um usuário com esse e-mail.';
                } else {

                    $model->criar($nome, $email, $senha, 'paciente');

                    Auth::login($email, $senha, false);
                    $this->redirect('consulta/minhas');
                }
            }
        }

        $this->view('auth/registro', ['erro' => $erro], 'Cadastrar');
    }

    public function logout(): void {
        Auth::logout();
        $this->redirect('home');
    }
}
