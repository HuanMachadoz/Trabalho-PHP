<?php

class Controller {

    protected function view(string $view, array $dados = [], string $titulo = 'Clínica Vida+'): void {

        extract($dados);

        require __DIR__ . '/../views/layout/header.php';
        require __DIR__ . '/../views/' . $view . '.php';
        require __DIR__ . '/../views/layout/footer.php';
    }

    protected function redirect(string $rota): void {
        header('Location: index.php?r=' . $rota);
        exit;
    }
}
