<?php

require_once __DIR__ . '/../../core/Auth.php';
$u = Auth::usuario();
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= htmlspecialchars($titulo ?? 'Clínica Vida+') ?></title>
<!-- Bootstrap 5 (CDN) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="public/css/style.css">
</head>
<body>
<header class="bg-primary text-white py-3 mb-4 shadow-sm">
  <div class="container d-flex justify-content-between align-items-center">
    <h1 class="h4 m-0">
      <a href="index.php?r=home" class="text-white text-decoration-none">Clínica Vida+</a>
    </h1>
    <nav>
      <a class="text-white me-3" href="index.php?r=home">Início</a>
      <a class="text-white me-3" href="index.php?r=pagina/especialidades">Especialidades</a>
      <a class="text-white me-3" href="index.php?r=pagina/equipe">Equipe</a>
      <a class="text-white me-3" href="index.php?r=pagina/sobre">Sobre</a>
      <a class="text-white me-3" href="index.php?r=pagina/contato">Contato</a>

      <?php if ($u): ?>
        <?php if ($u['tipo'] === 'admin'): ?>
          <a class="text-white me-3" href="index.php?r=admin">Painel</a>
        <?php else: ?>
          <a class="text-white me-3" href="index.php?r=consulta/minhas">Minhas Consultas</a>
        <?php endif; ?>
        <span class="me-2">Olá, <strong><?= htmlspecialchars($u['nome']) ?></strong></span>
        <a class="btn btn-light btn-sm" href="index.php?r=auth/logout">Sair</a>
      <?php else: ?>
        <a class="btn btn-light btn-sm me-2" href="index.php?r=auth/login">Entrar</a>
        <a class="btn btn-outline-light btn-sm" href="index.php?r=auth/registro">Cadastrar</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
<main class="container">
<?php

if (!empty($_COOKIE['ultimo_acesso']) && $u): ?>
  <div class="alert alert-info py-2 small">
    Último acesso registrado: <strong><?= htmlspecialchars($_COOKIE['ultimo_acesso']) ?></strong>
  </div>
<?php endif; ?>
