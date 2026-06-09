<section>
  <h2>Painel do Administrador</h2>
  <p class="text-muted">Visão geral e atalhos para os CRUDs.</p>

  <div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card text-bg-primary"><div class="card-body">
      <h6>Usuários</h6><h3><?= (int)$totais['usuarios'] ?></h3></div></div></div>
    <div class="col-md-3"><div class="card text-bg-success"><div class="card-body">
      <h6>Médicos</h6><h3><?= (int)$totais['medicos'] ?></h3></div></div></div>
    <div class="col-md-3"><div class="card text-bg-info"><div class="card-body">
      <h6>Especialidades</h6><h3><?= (int)$totais['especialidades'] ?></h3></div></div></div>
    <div class="col-md-3"><div class="card text-bg-warning"><div class="card-body">
      <h6>Consultas</h6><h3><?= (int)$totais['consultas'] ?></h3></div></div></div>
  </div>

  <nav class="d-flex gap-2 flex-wrap">
    <a class="btn btn-outline-primary" href="index.php?r=especialidade">Gerenciar Especialidades</a>
    <a class="btn btn-outline-primary" href="index.php?r=medico">Gerenciar Médicos</a>
    <a class="btn btn-outline-primary" href="index.php?r=consulta">Todas as Consultas</a>
  </nav>
</section>
