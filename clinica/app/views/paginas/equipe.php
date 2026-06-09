<section>
  <h2>Nossa Equipe</h2>
  <p class="text-muted">Profissionais que cuidam de você.</p>
  <div class="row g-3">
    <?php foreach ($lista as $m): ?>
      <article class="col-md-6">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($m['nome']) ?></h5>
            <h6 class="card-subtitle mb-2 text-muted">
              <?= htmlspecialchars($m['especialidade_nome']) ?> — CRM <?= htmlspecialchars($m['crm']) ?>
            </h6>
            <p class="card-text small"><?= nl2br(htmlspecialchars($m['bio'] ?? '')) ?></p>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
    <?php if (empty($lista)): ?>
      <p class="text-muted">Nenhum médico cadastrado ainda.</p>
    <?php endif; ?>
  </div>
</section>
