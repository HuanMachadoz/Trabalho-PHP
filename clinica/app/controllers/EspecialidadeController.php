<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Csrf.php';
require_once __DIR__ . '/../models/Especialidade.php';

class EspecialidadeController extends Controller {

    public function __construct() {
        Auth::exigirAdmin();
    }

    public function index(): void {
        $lista = (new Especialidade())->listar();
        $this->view('especialidades/index', ['lista' => $lista], 'Especialidades');
    }

    public function novo(): void {
        $erro = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::validar();
            $nome = trim($_POST['nome'] ?? '');
            $desc = trim($_POST['descricao'] ?? '');
            if ($nome === '') {
                $erro = 'O nome é obrigatório.';
            } else {
                (new Especialidade())->criar($nome, $desc);
                $this->redirect('especialidade');
            }
        }
        $this->view('especialidades/form', [
            'erro' => $erro,
            'item' => null,
        ], 'Nova Especialidade');
    }

    public function editar(): void {
        $id = (int)($_GET['id'] ?? 0);
        $model = new Especialidade();
        $item  = $model->buscar($id);
        if (!$item) { $this->redirect('especialidade'); }

        $erro = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::validar();
            $nome = trim($_POST['nome'] ?? '');
            $desc = trim($_POST['descricao'] ?? '');
            if ($nome === '') {
                $erro = 'O nome é obrigatório.';
            } else {
                $model->atualizar($id, $nome, $desc);
                $this->redirect('especialidade');
            }
        }
        $this->view('especialidades/form', [
            'erro' => $erro,
            'item' => $item,
        ], 'Editar Especialidade');
    }

    public function excluir(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->redirect('especialidade'); }
        Csrf::validar();
        $id = (int)($_POST['id'] ?? 0);
        (new Especialidade())->excluir($id);
        $this->redirect('especialidade');
    }
}
