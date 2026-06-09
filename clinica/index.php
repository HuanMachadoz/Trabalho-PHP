<?php

session_start();

$rota = $_GET['r'] ?? 'home';

$partes = explode('/', $rota);
$ctrl   = $partes[0] ?? 'home';
$acao   = $partes[1] ?? 'index';

$mapa = [
    'home'          => 'HomeController',
    'auth'          => 'AuthController',
    'pagina'        => 'PaginaController',
    'admin'         => 'AdminController',
    'especialidade' => 'EspecialidadeController',
    'medico'        => 'MedicoController',
    'consulta'      => 'ConsultaController',
];

if (!isset($mapa[$ctrl])) {
    http_response_code(404);
    die('Rota não encontrada: ' . htmlspecialchars($rota));
}

$classe = $mapa[$ctrl];
$arquivo = __DIR__ . '/app/controllers/' . $classe . '.php';
if (!file_exists($arquivo)) {
    http_response_code(500);
    die('Controller não encontrado: ' . htmlspecialchars($classe));
}
require_once $arquivo;

$obj = new $classe();
if (!method_exists($obj, $acao)) {
    http_response_code(404);
    die('Ação não encontrada: ' . htmlspecialchars($acao));
}

$obj->$acao();
