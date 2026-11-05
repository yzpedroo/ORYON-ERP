<?php
require_once __DIR__ . '/includes/header.php';
$pdo = getPDO();

if ($_SERVER['REQUEST_METHOD']==='POST') {
    csrfCheck();
    $acao = $_POST['acao'] ?? '';
    if ($acao==='criar') {
        $pdo->prepare("INSERT INTO fornecedores (nome,email,telefone,endereco,cnpj) VALUES (?,?,?,?,?)")
            ->execute([$_POST['nome'],$_POST['email'],$_POST['telefone'],$_POST['endereco'],$_POST['cnpj']]);
    } elseif ($acao==='editar') {
        $pdo->prepare("UPDATE fornecedores SET nome=?,email=?,telefone=?,endereco=?,cnpj=? WHERE id_fornecedor=?")
            ->execute([$_POST['nome'],$_POST['email'],$_POST['telefone'],$_POST['endereco'],$_POST['cnpj'],$_POST['id_fornecedor']]);
    }
    header('Location: fornecedores.php'); exit;
}
if (isset($_GET['excluir'])) {
    $pdo->prepare("DELETE FROM fornecedores WHERE id_fornecedor=?")->execute([(int)$_GET['excluir']]);
    header('Location: fornecedores.php'); exit;
}
$edit = null;
if (isset($_GET['editar'])) {
    $s = $pdo->prepare("SELECT * FROM fornecedores WHERE id_fornecedor=?"); $s->execute([(int)$_GET['editar']]);
    $edit = $s->fetch();
}
$lista = $pdo->query("SELECT * FROM fornecedores ORDER BY id_fornecedor DESC")->fetchAll();
include __DIR__ . '/includes/sidebar.php';
?>
<main class="main-content">
  <h1 class="page-title">Fornecedores</h1>
  <p class="page-sub">Cadastro de fornecedores</p>
  <div class="split">
    <div class="card-table">
      <h5><?= $edit?'Editar fornecedor':'Novo fornecedor' ?></h5>
      <form method="POST">
        <input type="hidden" name="csrf" value="<?= csrfToken() ?>">
        <input type="hidden" name="acao" value="<?= $edit?'editar':'criar' ?>">
        <?php if ($edit): ?><input type="hidden" name="id_fornecedor" value="<?= $edit['id_fornecedor'] ?>"><?php endif; ?>
        <div class="form-group"><label>Nome</label>
          <input name="nome" class="input-oryon" required value="<?= e($edit['nome']??'') ?>"></div>
        <div class="form-group"><label>E-mail</label>
          <input type="email" name="email" class="input-oryon" value="<?= e($edit['email']??'') ?>"></div>
        <div class="row-2">
          <div class="form-group"><label>Telefone</label>
            <input name="telefone" class="input-oryon" value="<?= e($edit['telefone']??'') ?>"></div>
          <div class="form-group"><label>CNPJ</label>
            <input name="cnpj" class="input-oryon" value="<?= e($edit['cnpj']??'') ?>"></div>
        </div>
        <div class="form-group"><label>Endereço</label>
          <input name="endereco" class="input-oryon" value="<?= e($edit['endereco']??'') ?>"></div>
        <button class="btn-oryon" style="width:100%;justify-content:center;"><?= $edit?'Salvar':'Cadastrar' ?></button>
        <?php if ($edit): ?><a href="fornecedores.php" style="display:block;text-align:center;margin-top:8px;font-size:12px;color:var(--muted);">Cancelar</a><?php endif; ?>
      </form>
    </div>
    <div class="card-table">
      <h5>Lista de fornecedores</h5>
      <table class="tbl">
        <thead><tr><th>#</th><th>Nome</th><th>E-mail</th><th>CNPJ</th><th>Ações</th></tr></thead>
        <tbody>
        <?php if (!$lista): ?><tr><td colspan="5" class="empty">Nenhum fornecedor cadastrado.</td></tr>
        <?php else: foreach ($lista as $f): ?>
          <tr>
            <td><?= $f['id_fornecedor'] ?></td>
            <td><?= e($f['nome']) ?></td>
            <td><?= e($f['email'] ?: '—') ?></td>
            <td><?= e($f['cnpj'] ?: '—') ?></td>
            <td>
              <a href="?editar=<?= $f['id_fornecedor'] ?>" class="btn-edit">Editar</a>
              <a href="?excluir=<?= $f['id_fornecedor'] ?>" class="btn-danger" onclick="return confirm('Excluir fornecedor?')">Excluir</a>
            </td>
          </tr>
        <?php endforeach; endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>