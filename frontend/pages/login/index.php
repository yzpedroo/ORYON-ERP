<?php
session_start();

$erroLogin = $_SESSION["login_erro"] ?? "";

unset($_SESSION["login_erro"]);
?>


<!doctype html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7f8">

    <title>Entrar | Oryon ERP</title>

    <!-- Ícone da página -->
    <link rel="icon" href="favicon.ico" sizes="any">

    <!-- CSS compartilhado -->
    <link rel="stylesheet" href="../../styles/shared.css">

    <!-- CSS exclusivo do login -->
    <link rel="stylesheet" href="login.css">

</head>


<body>
  <main class="login-layout">

    <section class="brand-panel" aria-label="Sobre o Oryon ERP">
 <svg class="animated-background" preserveAspectRatio="xMidYMid slice" viewBox="0 0 160 160" aria-hidden="true">
        <style>
            @keyframes rotate {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }

            .out-top {
                animation: rotate 20s linear infinite;
                transform-origin: 13px 25px;
            }

            .in-top {
                animation: rotate 10s linear infinite;
                transform-origin: 13px 25px;
            }

            .out-bottom {
                animation: rotate 25s linear infinite;
                transform-origin: 84px 93px;
            }

            .in-bottom {
                animation: rotate 15s linear infinite;
                transform-origin: 84px 93px;
            }
        </style>

 <path fill="#75376A" class="out-top" d="M37-5C25.1-14.7,5.7-19.1-9.2-10-28.5,1.8-32.7,31.1-19.8,49c15.5,21.5,52.6,22,67.2,2.3C59.4,35,53.7,8.5,37-5Z"/>
    <path fill="#462959" class="in-top" d="M20.6,4.1C11.6,1.5-1.9,2.5-8,11.2-16.3,23.1-8.2,45.6,7.4,50S42.1,38.9,41,24.5C40.2,14.1,29.4,6.6,20.6,4.1Z"/>
    <path fill="#462959" class="out-bottom" d="M105.9,48.6c-12.4-8.2-29.3-4.8-39.4.8-23.4,12.8-37.7,51.9-19.1,74.1s63.9,15.3,76-5.6c7.6-13.3,1.8-31.1-2.3-43.8C117.6,63.3,114.7,54.3,105.9,48.6Z"/>
    <path fill="#75376A" class="in-bottom" d="M102,67.1c-9.6-6.1-22-3.1-29.5,2-15.4,10.7-19.6,37.5-7.6,47.8s35.9,3.9,44.5-12.5C115.5,92.6,113.9,74.6,102,67.1Z"/>
</svg>
      <a class="brand" href="#cadastro" aria-label="Oryon ERP, início">
        <img class="brand-logo" src="../../assets/oryon-login-logo.jpeg" alt="">
        <span>Oryon<span class="brand-light"> | ERP</span></span>
      </a>

      <div class="brand-copy">
        <span class="eyebrow">
          <span class="eyebrow-dot"></span>
          GESTÃO MAIS SIMPLES
        </span>

        <h1>Seu negócio<br>em <span>boas mãos.</span></h1>

        <p>
          Organize sua empresa e acompanhe o que importa em um só lugar.
        </p>
      </div>

      <div class="panel-note">
        <span class="note-icon" aria-hidden="true">✦</span>
        <span>
          Feito para simplificar<br>
          a rotina de quem empreende.
        </span>
      </div>

      <!-- Círculos decorativos -->

    </section>

    <section class="form-panel" id="inicio" aria-labelledby="form-title">

      <div class="form-wrap">

        <div class="mobile-brand" aria-hidden="true">
         class="brand-logo" sr  <imgc="../../assets/oryon-login-logo.jpeg" alt="">
          oryon<span class="brand-light">.erp</span>
        </div>

        <div class="form-heading">
          <span class="eyebrow form-eyebrow">BEM-VINDO DE VOLTA</span>

          <h2 id="form-title">Acesse sua conta</h2>

          <p>Entre com seus dados para continuar.</p>
        </div>

                <form id="login-form" method="POST" action="../../../backend/pages/login.php">
      <div class="field-group">
            <label for="email">E-mail</label>

            <div class="input-wrap">
              <span class="input-icon" aria-hidden="true">✉</span>

              <input
                id="email"
                name="email"
                type="email"
                placeholder="voce@empresa.com.br"
                autocomplete="email"
                inputmode="email"
                required
                aria-describedby="email-error"
              >
            </div>

            <small class="field-error" id="email-error"></small>
          </div>

          <div class="field-group">

            <div class="label-row">
              <label for="senha">Senha</label>
              <a class="text-link inactive-link" href="#recuperar">
                Esqueceu a senha?
              </a>
            </div>

            <div class="input-wrap">
              <span class="input-icon lock-icon" aria-hidden="true">🔒︎</span>

              <input
                id="senha"
                name="senha"
                type="password"
                placeholder="Digite sua senha"
                autocomplete="current-password"
                required
                aria-describedby="senha-error"
              >

              <button
                class="toggle-password"
                type="button"
                aria-label="Mostrar senha"
                aria-pressed="false"
              >
                Mostrar
              </button>
            </div>

            <small class="field-error" id="senha-error"></small>
          </div>

          <button class="submit-button" type="submit">
            Entrar
            <span aria-hidden="true"></span>
          </button>
          <p class="signup-text">
              Sem uma conta empresarial?
              <a href="../cadastroemp/cadastro-empresa.html">Crie uma.</a>
          </p>
<p
    class="status-message"
    id="form-status"
    role="alert"
    aria-live="polite"
>
    <?php
    if ($erroLogin !== "") {
        echo htmlspecialchars($erroLogin, ENT_QUOTES, "UTF-8");
    }
    ?>
</p>

        </form>

        <div class="security-note">
          <span aria-hidden="true">◈</span>
          Seus dados são tratados com cuidado.
        </div>

      </div>

      <footer class="page-footer">
        © 2026 Oryon ERP
        <span>•</span>
        Gestão feita para crescer.
      </footer>

    </section>

  </main>
</body>
</html>
