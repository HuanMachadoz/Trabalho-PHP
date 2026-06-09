<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Csrf.php';
require_once __DIR__ . '/../models/Medico.php';
require_once __DIR__ . '/../models/Especialidade.php';

class MedicoController extends Controller {

    public function __construct() {
        Auth::exigirAdmin();
    }

    public function index(): void {
        $lista = (new Medico())->listar();
        $this->view('medicos/index', ['lista' => $lista], 'Médicos');
    }

    public function novo(): void {
        $erro = '';
        $especialidades = (new Especialidade())->listar();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::validar();
            $nome = trim($_POST['nome'] ?? '');
            $crm  = trim($_POST['crm']  ?? '');
            $esp  = (int)($_POST['especialidade_id'] ?? 0);
            $bio  = trim($_POST['bio']  ?? '');

            if ($nome === '' || $crm === '' || $esp <= 0) {
                $erro = 'Preencha nome, CRM e especialidade.';
            } else {
                (new Medico())->criar($nome, $crm, $esp, $bio);
                $this->redirect('medico');
            }
        }
        $this->view('medicos/form', [
            'erro' => $erro,
            'item' => null,
            'especialidades' => $especialidades,
        ], 'Novo Médico');
    }

    public function editar(): void {
        $id = (int)($_GET['id'] ?? 0);
        $model = new Medico();
        $item = $model->buscar($id);
        if (!$item) { $this->redirect('medico'); }

        $erro = '';
        $especialidades = (new Especialidade())->listar();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::validar();
            $nome = trim($_POST['nome'] ?? '');
            $crm  = trim($_POST['crm']  ?? '');
            $esp  = (int)($_POST['especialidade_id'] ?? 0);
            $bio  = trim($_POST['bio']  ?? '');

            if ($nome === '' || $crm === '' || $esp <= 0) {
                $erro = 'Preencha nome, CRM e especialidade.';
            } else {
                $model->atualizar($id, $nome, $crm, $esp, $bio);
                $this->redirect('medico');
            }
        }
        $this->view('medicos/form', [
            'erro' => $erro,
            'item' => $item,
            'especialidades' => $especialidades,
        ], 'Editar Médico');
    }

    public function excluir(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->redirect('medico'); }
        Csrf::validar();
        $id = (int)($_POST['id'] ?? 0);
        (new Medico())->excluir($id);
        $this->redirect('medico');
    }
}
