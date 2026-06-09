<?php require_once __DIR__ . '/../../core/Csrf.php'; ?>
<section class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-body">
        <h2 class="h4 mb-3">Criar conta de paciente</h2>
        <?php if (!empty($erro)): ?>
          <div class="alert alert-danger py-2"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        <form method="post" action="index.php?r=auth/registro">
          <?= Csrf::input() ?>
          <div class="mb-3">
            <label class="form-label">Nome</label>
            <input type="text" name="nome" class="form-control" required minlength="3">
          </div>
          <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Senha (mín. 6 caracteres)</label>
            <input type="password" name="senha" class="form-control" required minlength="6">
          </div>
          <button class="btn btn-primary w-100">Cadastrar</button>
        </form>
      </div>
    </div>
  </div>
</section>
