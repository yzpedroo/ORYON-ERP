<?php
require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/functions.php';
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrfCheck();
    $nome  = trim($_POST['nome'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $senha = $_POST['senha'] ?? '';
    if (!$nome || !$email || strlen($senha) < 6) {
        $erro = 'Preencha tudo. Senha mínima: 6 caracteres.';
    } else {
        $pdo = getPDO();
        $s = $pdo->prepare('SELECT id_usuario FROM usuarios WHERE email=?');
        $s->execute([$email]);
        if ($s->fetch()) { $erro = 'E-mail já cadastrado.'; }
        else {
            $pdo->prepare('INSERT INTO usuarios (nome,email,senha_hash) VALUES (?,?,?)')
                ->execute([$nome, $email, password_hash($senha, PASSWORD_DEFAULT)]);
            header('Location: index.php'); exit;
        }
    }
}
?>
<!doctype html>
<html lang="pt-BR"><head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Criar conta | Oryon ERP</title>
<link rel="stylesheet" href="../frontend/login/styles.css">
</head><body>
<main class="login-layout">
  <section class="brand-panel">
    <a class="brand" href="index.php">
      <img class="brand-logo" src="../frontend/login/assets/oryon-login-logo.jpeg" alt="">
      <span>Oryon<span class="brand-light"> | ERP</span></span>
    </a>
    <div class="brand-copy">
      <span class="eyebrow"><span class="eyebrow-dot"></span> COMECE AGORA</span>
      <h1>Crie sua conta<br>em <span>segundos.</span></h1>
      <p>Comece a organizar seu negócio hoje mesmo.</p>
    </div>
    <div class="panel-note"><span class="note-icon">✦</span><span>Feito para simplificar<br>a rotina de quem empreende.</span></div>
    <span class="panel-orbit orbit-one"></span>
    <span class="panel-orbit orbit-two"></span>
  </section>
  <section class="form-panel">
    <div class="form-wrap">
      <div class="form-heading">
        <span class="eyebrow form-eyebrow">NOVO POR AQUI</span>
        <h2>Crie sua conta</h2>
        <p>Preencha os dados abaixo.</p>
      </div>
      <?php if ($erro): ?><p style="color:#b33b3b;font-size:12px;text-align:center;margin-bottom:14px;"><?= e($erro) ?></p><?php endif; ?>
      <form method="POST">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <div class="field-group"><label>Nome</label>
          <div class="input-wrap"><input name="nome" required value="<?= e($_POST['nome']??'') ?>"></div></div>
        <div class="field-group"><label>E-mail</label>
          <div class="input-wrap"><input type="email" name="email" required value="<?= e($_POST['email']??'') ?>"></div></div>
        <div class="field-group"><label>Senha (mín. 6)</label>
          <div class="input-wrap"><input type="password" name="senha" required></div></div>
        <button class="submit-button" type="submit">Criar conta <span>→</span></button>
      </form>
      <p class="signup-note">Já tem conta? <a href="index.php">Entrar</a></p>
    </div>
  </section>
</main>
</body></html>