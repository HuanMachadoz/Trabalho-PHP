<?php require_once __DIR__ . '/../../core/Csrf.php'; ?>
<section class="row justify-content-center">
  <div class="col-md-8">
    <h2><?= $item ? 'Editar' : 'Novo' ?> Médico</h2>
    <?php if (!empty($erro)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>
    <form method="post">
      <?= Csrf::input() ?>
      <div class="mb-3">
        <label class="form-label">Nome</label>
        <input type="text" name="nome" class="form-control" required
               value="<?= htmlspecialchars($item['nome'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">CRM</label>
        <input type="text" name="crm" class="form-control" required
               value="<?= htmlspecialchars($item['crm'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label">Especialidade</label>
        <select name="especialidade_id" class="form-select" required>
          <option value="">-- selecione --</option>
          <?php foreach ($especialidades as $e): ?>
            <option value="<?= (int)$e['id'] ?>"
              <?= (isset($item['especialidade_id']) && (int)$item['especialidade_id'] === (int)$e['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($e['nome']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Bio</label>
        <textarea name="bio" class="form-control" rows="3"><?= htmlspecialchars($item['bio'] ?? '') ?></textarea>
      </div>
      <button class="btn btn-primary">Salvar</button>
      <a class="btn btn-secondary" href="index.php?r=medico">Cancelar</a>
    </form>
  </div>
</section>
