<section class="p-5 bg-light rounded-3 mb-4 text-center">
  <h2 class="display-6">Sua saúde em boas mãos</h2>
  <p class="lead">Agende consultas com nossos especialistas em poucos cliques.</p>
  <a class="btn btn-primary" href="index.php?r=auth/registro">Criar conta</a>
  <a class="btn btn-outline-primary" href="index.php?r=pagina/equipe">Conheça a equipe</a>
</section>

<section class="mb-4">
  <h3>Especialidades em destaque</h3>
  <div class="row g-3 mt-1">
    <?php foreach ($especialidades as $e): ?>
      <div class="col-md-4">
        <article class="card h-100">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($e['nome']) ?></h5>
            <p class="card-text small"><?= htmlspecialchars($e['descricao'] ?? '') ?></p>
          </div>
        </article>
      </div>
    <?php endforeach; ?>
    <?php if (empty($especialidades)): ?>
      <p class="text-muted">Ainda não há especialidades cadastradas.</p>
    <?php endif; ?>
  </div>
</section>

<section>
  <h3>Médicos em destaque</h3>
  <ul class="list-group">
    <?php foreach ($medicos as $m): ?>
      <li class="list-group-item">
        <strong><?= htmlspecialchars($m['nome']) ?></strong>
        — <?= htmlspecialchars($m['especialidade_nome']) ?>
        <span class="text-muted small">(CRM <?= htmlspecialchars($m['crm']) ?>)</span>
      </li>
    <?php endforeach; ?>
    <?php if (empty($medicos)): ?>
      <li class="list-group-item text-muted">Nenhum médico cadastrado ainda.</li>
    <?php endif; ?>
  </ul>
</section>
