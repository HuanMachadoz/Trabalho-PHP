<?php require_once __DIR__ . '/../../core/Csrf.php'; ?>
<section class="row justify-content-center">
  <div class="col-md-8">
    <h2><?= $item ? 'Editar' : 'Agendar' ?> Consulta</h2>
    <?php if (!empty($erro)): ?>
      <div class="alert alert-danger"><?= htmlspecialchars($erro) ?></div>
    <?php endif; ?>
    <form method="post">
      <?= Csrf::input() ?>
      <div class="mb-3">
        <label class="form-label">Médico</label>
        <select name="medico_id" class="form-select" required>
          <option value="">-- selecione --</option>
          <?php foreach ($medicos as $m): ?>
            <option value="<?= (int)$m['id'] ?>"
              <?= (isset($item['medico_id']) && (int)$item['medico_id'] === (int)$m['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($m['nome']) ?> — <?= htmlspecialchars($m['especialidade_nome']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Data e Hora</label>
        <?php

          $dhVal = '';
          if (!empty($item['data_hora'])) {
              $dhVal = date('Y-m-d\TH:i', strtotime($item['data_hora']));
          }
        ?>
        <input type="datetime-local" name="data_hora" class="form-control" required
               value="<?= htmlspecialchars($dhVal) ?>">
      </div>

      <?php if ($modoAdmin && $item): ?>
        <div class="mb-3">
          <label class="form-label">Status</label>
          <select name="status" class="form-select">
            <?php foreach (['agendada','realizada','cancelada'] as $s): ?>
              <option value="<?= $s ?>" <?= ($item['status'] === $s) ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach; ?>
          </select>
        </div>
      <?php else: ?>
        <input type="hidden" name="status" value="<?= htmlspecialchars($item['status'] ?? 'agendada') ?>">
      <?php endif; ?>

      <div class="mb-3">
        <label class="form-label">Observação</label>
        <textarea name="observacao" class="form-control" rows="3"><?= htmlspecialchars($item['observacao'] ?? '') ?></textarea>
      </div>
      <button class="btn btn-primary">Salvar</button>
      <a class="btn btn-secondary" href="index.php?r=<?= $modoAdmin ? 'consulta' : 'consulta/minhas' ?>">Cancelar</a>
    </form>
  </div>
</section>
