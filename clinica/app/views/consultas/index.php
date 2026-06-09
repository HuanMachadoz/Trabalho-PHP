<?php require_once __DIR__ . '/../../core/Csrf.php'; ?>
<section>
  <h2>Todas as Consultas (Admin)</h2>
  <table class="table table-striped">
    <thead><tr>
      <th>#</th><th>Paciente</th><th>Médico</th><th>Especialidade</th>
      <th>Data/Hora</th><th>Status</th><th>Ações</th>
    </tr></thead>
    <tbody>
      <?php foreach ($lista as $c): ?>
        <tr>
          <td><?= (int)$c['id'] ?></td>
          <td><?= htmlspecialchars($c['paciente_nome']) ?></td>
          <td><?= htmlspecialchars($c['medico_nome']) ?></td>
          <td><?= htmlspecialchars($c['especialidade_nome']) ?></td>
          <td><?= htmlspecialchars(date('d/m/Y H:i', strtotime($c['data_hora']))) ?></td>
          <td><span class="badge bg-secondary"><?= htmlspecialchars($c['status']) ?></span></td>
          <td>
            <a class="btn btn-sm btn-primary" href="index.php?r=consulta/editar&id=<?= (int)$c['id'] ?>">Editar</a>
            <form method="post" action="index.php?r=consulta/excluir" class="d-inline"
                  onsubmit="return confirm('Excluir esta consulta?');">
              <?= Csrf::input() ?>
              <input type="hidden" name="id" value="<?= (int)$c['id'] ?>">
              <button class="btn btn-sm btn-danger">Excluir</button>
            </form>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($lista)): ?>
        <tr><td colspan="7" class="text-center text-muted">Nenhuma consulta.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</section>
