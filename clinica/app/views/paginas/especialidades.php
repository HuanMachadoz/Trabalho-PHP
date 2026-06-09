<section>
  <h2>Especialidades</h2>
  <p class="text-muted">Áreas de atuação dos nossos médicos.</p>
  <div class="row g-3">
    <?php foreach ($lista as $e): ?>
      <article class="col-md-6">
        <div class="card h-100">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($e['nome']) ?></h5>
            <p class="card-text"><?= htmlspecialchars($e['descricao'] ?? '') ?></p>
          </div>
        </div>
      </article>
    <?php endforeach; ?>
    <?php if (empty($lista)): ?>
      <p class="text-muted">Nenhuma especialidade cadastrada.</p>
    <?php endif; ?>
  </div>
</section>
