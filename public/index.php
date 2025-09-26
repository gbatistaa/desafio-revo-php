<?php
session_start();
require_once __DIR__ . '/../bootstrap.php';

use App\Model;
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Desafio</title>
  <?php include_once "./_header.include.php"; ?>
</head>

<body class="skin-blue layout-top-nav">
  <div class="wrapper">
    <header class="main-header">
      <nav class="navbar navbar-static-top">
        <div class="container-fluid">
          <a href="/" class="navbar-brand">Desafio</a>
        </div>
      </nav>
    </header>
    <div class="content-wrapper">
      <section class="content-header">
        <h1>Estoque de produtos</h1>
      </section>
      <section class="content">
        <?php if (isset($_SESSION['success_message'])): ?>
          <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h4><i class="icon fa fa-check"></i> Sucesso!</h4>
            <?= $_SESSION['success_message']; ?>
          </div>
          <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <div class="box">
          <div class="box-header with-border">
            <h3 class="box-title">Produtos</h3>
          </div>
          <div class="box-body">
            <table class="table table-hover table-striped">
              <thead>
                <tr>
                  <th style="width: 10px">#</th>
                  <th>Produto</th>
                  <th>Descrição</th>
                  <th>Preço</th>
                  <th>Estoque</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach (Model\Produto::all() as $produto):
                  $badgeColor = ($produto->estoqueAtual > 0 ? 'green' : 'red')
                    ?>
                  <tr>
                    <td><a href="<?= $produto->linkEditarEstoque ?>"><?= $produto->id; ?></a></td>
                    <td><a href="<?= $produto->linkEditarEstoque ?>"><?= htmlspecialchars($produto->nome); ?></a>
                    </td>
                    <td><a href="<?= $produto->linkEditarEstoque ?>"><?= htmlspecialchars($produto->descricao); ?></a>
                    </td>
                    <td><a href="<?= $produto->linkEditarEstoque ?>">R$
                        <?= number_format($produto->preco, 2, ',', '.'); ?></a></td>
                    <td>
                      <a class="badge bg-<?= $badgeColor ?>" href="<?= $produto->linkEditarEstoque ?>">
                        <?= $produto->estoqueAtual ?>
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <div class="box-footer clearfix">
          </div>
        </div>
      </section>
    </div>
  </div>
  <script src="https://adminlte.io/themes/AdminLTE/bower_components/jquery/dist/jquery.min.js"></script>
  <script src="https://adminlte.io/themes/AdminLTE/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
  <script src="https://adminlte.io/themes/AdminLTE/dist/js/adminlte.min.js"></script>
</body>

</html>