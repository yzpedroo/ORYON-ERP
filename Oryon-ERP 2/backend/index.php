<?php
require_once __DIR__ . '/includes/auth.php';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfCheck();
    if (login(trim($_POST['email'] ?? ''), $_POST['senha'] ?? '')) {
        header('Location: dashboard.php'); exit;
    }
    $erro = 'E-mail ou senha inválidos.';
}
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#f5f7f8">
  <title>Entrar | Oryon ERP</title>
  <!-- CAMINHOS ABSOLUTOS PARA O CSS E FAVICONS -->
  <link rel="icon" href="/Oryon-ERP/frontend/login/favicon.ico" sizes="any">
  <link rel="icon" type="image/png" sizes="32x32" href="/Oryon-ERP/frontend/login/assets/oryon-favicon-32.png">
  <link rel="stylesheet" href="/Oryon-ERP/frontend/login/styles.css">

  <!-- 👇 CÓDIGO DE TESTE 👇 -->
  <style>
    .input-wrap input {
      display: block !important;
      width: 100% !important;
      height: 49px !important;
      border: 2px solid red !important;
      background: #ffffff !important;
    }
  </style>
  <!-- 👆 FIM DO CÓDIGO DE TESTE 👆 -->

</head>
<body>
  <main class="login-layout">
    <section class="brand-panel" aria-label="Sobre o Oryon ERP">
      <a class="brand" href="#" aria-label="Oryon ERP">
        <!-- CAMINHO ABSOLUTO PARA A IMAGEM -->
        <img class="brand-logo" src="/Oryon-ERP/frontend/login/assets/oryon-login-logo.jpeg" alt="">
        <span>Oryon<span class="brand-light"> | ERP</span></span>
      </a>
      <div class="brand-copy">
        <span class="eyebrow"><span class="eyebrow-dot"></span> GESTÃO MAIS SIMPLES</span>
        <h1>Seu negócio<br>em <span>boas mãos.</span></h1>
        <p>Organize sua empresa e acompanhe o que importa em um só lugar.</p>
      </div>
      <div class="panel-note">
        <span class="note-icon" aria-hidden="true">✦</span>
        <span>Feito para simplificar<br>a rotina de quem empreende.</span>
      </div>
      <span class="panel-orbit orbit-one"></span>
      <span class="panel-orbit orbit-two"></span>
    </section>

    <section class="form-panel">
      <div class="form-wrap">
        <div class="mobile-brand" aria-hidden="true">
          <!-- CAMINHO ABSOLUTO PARA A IMAGEM -->
          <img class="brand-logo" src="/Oryon-ERP/frontend/login/assets/oryon-login-logo.jpeg" alt="">
          oryon<span class="brand-light">.erp</span>
        </div>
        <div class="form-heading">
          <span class="eyebrow form-eyebrow">BEM-VINDO DE VOLTA</span>
          <h2>Acesse sua conta</h2>
          <p>Entre com seus dados para continuar.</p>
        </div>

        <?php if ($erro): ?>
          <p style="color:#b33b3b;font-size:12px;text-align:center;margin-bottom:14px;"><?= e($erro) ?></p>
        <?php endif; ?>

        <form method="POST" novalidate>
          <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
          <div class="field-group">
            <label for="email">E-mail</label>
            <div class="input-wrap">
              <span class="input-icon">✉</span>
              <input id="email" name="email" type="email" placeholder="voce@empresa.com.br"
                     autocomplete="email" required value="<?= e($_POST['email'] ?? '') ?>">
            </div>
          </div>
          <div class="field-group">
            <div class="label-row">
              <label for="senha">Senha</label>
              <a class="text-link inactive-link" href="#">Esqueceu a senha?</a>
            </div>
            <div class="input-wrap">
              <span class="input-icon lock-icon">🔒︎</span>
              <input id="senha" name="senha" type="password" placeholder="Digite sua senha"
                     autocomplete="current-password" required>
              <button class="toggle-password" type="button">Mostrar</button>
            </div>
          </div>
          <button class="submit-button" type="submit">Entrar na minha conta <span>→</span></button>
        </form>

        <p class="signup-note">Ainda não tem uma conta empresarial? <a href="cadastro.php">Crie uma</a></p>
        <div class="security-note"><span>◈</span> Seus dados são tratados com cuidado.</div>
      </div>
      <footer class="page-footer">© 2026 Oryon ERP <span>•</span> Gestão feita para crescer.</footer>
    </section>
  </main>
  <script>
    document.querySelector('.toggle-password').addEventListener('click', function(){
      const p = document.getElementById('senha');
      const vis = p.type === 'text';
      p.type = vis ? 'password' : 'text';
      this.textContent = vis ? 'Mostrar' : 'Ocultar';
    });
  </script>
</body>
</html>