<?php require_once __DIR__ . '/../../core/Csrf.php'; ?>
<section>
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Médicos</h2>
    <a class="btn btn-success" href="index.php?r=medico/novo">+ Novo médico</a>
  </div>
  <table class="table table-striped">
    <thead><tr><th>ID</th><th>Nome</th><th>CRM</th><th>Especialidade</th><th>Ações</th></tr></thead>
    <tbody>
      <?php foreach ($lista as $m): ?>
        <tr>
          <td><?= (int)$m['id'] ?></td>
          <td><?= htmlspecialchars($m['nome']) ?></td>
          <td><?= htmlspecialchars($m['crm']) ?></td>
          <td><?= htmlspecialchars($m['especialidade_nome']) ?></td>
          <td>
            <a class="btn btn-sm btn-primary" href="index.php?r=medico/editar&id=<?= (int)$m['id'] ?>">Editar</a>
            <form method="post" action="index.php?r=medico/excluir" class="d-inline"
                  onsubmit="return confirm('Excluir este médico?');">
              <?= Csrf::input() ?>
              <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
              <button class="btn btn-sm btn-danger">Excluir</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($lista)): ?>
        <tr><td colspan="5" class="text-center text-muted">Nenhum médico.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</section>
