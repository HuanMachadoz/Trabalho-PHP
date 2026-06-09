<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/Especialidade.php';
require_once __DIR__ . '/../models/Medico.php';

class PaginaController extends Controller {

    public function especialidades(): void {
        $lista = (new Especialidade())->listar();
        $this->view('paginas/especialidades', ['lista' => $lista], 'Especialidades');
    }

    public function equipe(): void {
        $lista = (new Medico())->listar();
        $this->view('paginas/equipe', ['lista' => $lista], 'Nossa Equipe');
    }

    public function contato(): void {
        $this->view('paginas/contato', [], 'Contato');
    }

    public function sobre(): void {
        $this->view('paginas/sobre', [], 'Sobre');
    }
}
