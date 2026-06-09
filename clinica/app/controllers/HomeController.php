<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Especialidade.php';
require_once __DIR__ . '/../models/Medico.php';

class HomeController extends Controller {
    public function index(): void {
        $especialidades = (new Especialidade())->listar();
        $medicos        = (new Medico())->listar();
        $this->view('home/index', [
            'especialidades' => $especialidades,
            'medicos'        => array_slice($medicos, 0, 3),
        ], 'Início - Clínica Vida+');
    }
}
