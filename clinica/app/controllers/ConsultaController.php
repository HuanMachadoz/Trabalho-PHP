<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Csrf.php';
require_once __DIR__ . '/../models/Consulta.php';
require_once __DIR__ . '/../models/Medico.php';

class ConsultaController extends Controller {

    public function __construct() {
        Auth::exigirLogin();
    }

    public function index(): void {
        Auth::exigirAdmin();
        $lista = (new Consulta())->listarTodas();
        $this->view('consultas/index', ['lista' => $lista], 'Todas as Consultas');
    }

    public function minhas(): void {
        $u = Auth::usuario();
        $lista = (new Consulta())->listarDoPaciente((int)$u['id']);
        $this->view('consultas/minhas', ['lista' => $lista], 'Minhas Consultas');
    }

    public function nova(): void {
        $erro = '';
        $medicos = (new Medico())->listar();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::validar();
            $medicoId = (int)($_POST['medico_id'] ?? 0);
            $dataHora = trim($_POST['data_hora'] ?? '');
            $obs      = trim($_POST['observacao'] ?? '');

            $dataHora = str_replace('T', ' ', $dataHora);
            if (strlen($dataHora) === 16) { $dataHora .= ':00'; }

            if ($medicoId <= 0 || $dataHora === '') {
                $erro = 'Escolha um médico e a data/hora.';
            } else {
                $u = Auth::usuario();
                (new Consulta())->criar((int)$u['id'], $medicoId, $dataHora, $obs);
                $this->redirect('consulta/minhas');
            }
        }
        $this->view('consultas/form', [
            'erro'    => $erro,
            'item'    => null,
            'medicos' => $medicos,
            'modoAdmin' => false,
        ], 'Agendar Consulta');
    }

    public function editar(): void {
        $id = (int)($_GET['id'] ?? 0);
        $model = new Consulta();
        $item = $model->buscar($id);
        if (!$item) { $this->redirect('consulta/minhas'); }

        $u = Auth::usuario();
        $ehAdmin = ($u['tipo'] === 'admin');
        if (!$ehAdmin && (int)$item['paciente_id'] !== (int)$u['id']) {
            http_response_code(403);
            die('Você só pode editar suas próprias consultas.');
        }

        $erro = '';
        $medicos = (new Medico())->listar();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            Csrf::validar();
            $medicoId = (int)($_POST['medico_id'] ?? 0);
            $dataHora = trim($_POST['data_hora'] ?? '');
            $status   = $_POST['status'] ?? 'agendada';
            $obs      = trim($_POST['observacao'] ?? '');
            $dataHora = str_replace('T', ' ', $dataHora);
            if (strlen($dataHora) === 16) { $dataHora .= ':00'; }

            switch ($status) {
                case 'agendada':
                case 'realizada':
                case 'cancelada':
                    break;
                default:
                    $status = 'agendada';
            }

            if ($medicoId <= 0 || $dataHora === '') {
                $erro = 'Preencha médico e data/hora.';
            } else {
                $model->atualizar($id, $medicoId, $dataHora, $status, $obs);
                $this->redirect($ehAdmin ? 'consulta' : 'consulta/minhas');
            }
        }

        $this->view('consultas/form', [
            'erro'      => $erro,
            'item'      => $item,
            'medicos'   => $medicos,
            'modoAdmin' => $ehAdmin,
        ], 'Editar Consulta');
    }

    public function excluir(): void {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') { $this->redirect('consulta/minhas'); }
        Csrf::validar();
        $id = (int)($_POST['id'] ?? 0);
        $model = new Consulta();
        $item  = $model->buscar($id);
        if (!$item) { $this->redirect('consulta/minhas'); }

        $u = Auth::usuario();
        $ehAdmin = ($u['tipo'] === 'admin');
        if (!$ehAdmin && (int)$item['paciente_id'] !== (int)$u['id']) {
            http_response_code(403);
            die('Você só pode excluir suas próprias consultas.');
        }
        $model->excluir($id);
        $this->redirect($ehAdmin ? 'consulta' : 'consulta/minhas');
    }
}
