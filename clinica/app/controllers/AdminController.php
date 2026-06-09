<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../models/Usuario.php';
require_once __DIR__ . '/../models/Medico.php';
require_once __DIR__ . '/../models/Especialidade.php';
require_once __DIR__ . '/../models/Consulta.php';

class AdminController extends Controller {
    public function __construct() {
        Auth::exigirAdmin();
    }

    public function index(): void {

        $totais = [
            'usuarios'       => count((new Usuario())->listar()),
            'medicos'        => count((new Medico())->listar()),
            'especialidades' => count((new Especialidade())->listar()),
            'consultas'      => count((new Consulta())->listarTodas()),
        ];
        $this->view('admin/index', ['totais' => $totais], 'Painel do Admin');
    }
}
