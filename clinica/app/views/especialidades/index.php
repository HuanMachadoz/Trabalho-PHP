<?php require_once __DIR__ . '/../../core/Csrf.php'; ?>
<section>
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Especialidades</h2>
    <a class="btn btn-success" href="index.php?r=especialidade/novo">+ Nova</a>
  </div>
  <table class="table table-striped">
    <thead><tr><th>ID</th><th>Nome</th><th>Descrição</th><th>Ações</th></tr></thead>
    <tbody>
      <?php foreach ($lista as $e): ?>
        <tr>
          <td><?= (int)$e['id'] ?></td>
          <td><?= htmlspecialchars($e['nome']) ?></td>
          <td><?= htmlspecialchars($e['descricao'] ?? '') ?></td>
          <td>
            <a class="btn btn-sm btn-primary" href="index.php?r=especialidade/editar&id=<?= (int)$e['id'] ?>">Editar</a>
            <form method="post" action="index.php?r=especialidade/excluir" class="d-inline"
                  onsubmit="return confirm('Excluir esta especialidade?');">
              <?= Csrf::input() ?>
              <input type="hidden" name="id" value="<?= (int)$e['id'] ?>">
              <button class="btn btn-sm btn-danger">Excluir</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($lista)): ?>
        <tr><td colspan="4" class="text-center text-muted">Nenhum registro.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</section>
