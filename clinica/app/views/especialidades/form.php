<?php require_once __DIR__ . '/../../core/Csrf.php'; ?>
<section class="row justify-content-center">
  <div class="col-md-7">
    <h2><?= $item ? 'Editar' : 'Nova' ?> Especialidade</h2>
    <?php if (!empty($erro)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>
    <form method="post">
      <?= Csrf::input() ?>
      <div class="mb-3">
        <label class="form-label">Nome</label>
        <input type="text" name="nome" class="form-control" required
               value="<?= htmlspecialchars($item['nome'] ?? ($_POST['nome'] ?? '')) ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Descrição</label>
        <textarea name="descricao" class="form-control" rows="3"><?= htmlspecialchars($item['descricao'] ?? ($_POST['descricao'] ?? '')) ?></textarea>
      </div>
      <button class="btn btn-primary">Salvar</button>
      <a class="btn btn-secondary" href="index.php?r=especialidade">Cancelar</a>
    </form>
  </div>
</section>
