<?php require_once __DIR__ . '/../../core/Csrf.php'; ?>
<section class="row justify-content-center">
  <div class="col-md-5">
    <div class="card shadow-sm">
      <div class="card-body">
        <h2 class="h4 mb-3">Entrar</h2>
        <?php if (!empty($erro)): ?>
          <div class="alert alert-danger py-2"><?= htmlspecialchars($erro) ?></div>
        <?php endif; ?>
        <form method="post" action="index.php?r=auth/login">
          <?= Csrf::input() ?>
          <div class="mb-3">
            <label class="form-label">E-mail</label>
            <input type="email" name="email" class="form-control" required
                   value="<?= htmlspecialchars($emailLembrado ?? '') ?>">
          </div>
          <div class="mb-3">
            <label class="form-label">Senha</label>
            <input type="password" name="senha" class="form-control" required>
          </div>
          <div class="form-check mb-3">
            <input type="checkbox" name="lembrar" id="lembrar" class="form-check-input"
                   <?= !empty($emailLembrado) ? 'checked' : '' ?>>
            <label class="form-check-label" for="lembrar">Lembrar meu e-mail (cookie)</label>
          </div>
          <button class="btn btn-primary w-100">Entrar</button>
        </form>
        <hr>
        <p class="small text-center mb-0">
          Não tem conta? <a href="index.php?r=auth/registro">Cadastre-se</a>
        </p>
      </div>
    </div>
  </div>
</section>
