<?php
session_start();
require_once __DIR__ . '/../bootstrap.php';

use App\Model;

// Garante que um ID de produto foi passado, senão redireciona
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
  header('Location: /');
  exit;
}

$produto = Model\Produto::find($_GET['id']);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Desafio - Editar Estoque</title>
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
        <div class="box box-primary">
          <?php if ($produto !== null): ?>
            <div class="box-header with-border">
              <h3 class="box-title">Editar estoque de <?= htmlspecialchars($produto->nome) ?></h3>
            </div>
            <div class="box-body">
              <?php if (isset($_SESSION['error_message'])): ?>
                <div class="alert alert-danger alert-dismissible">
                  <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                  <h4><i class="icon fa fa-ban"></i> Erro na Validação!</h4>
                  <?= $_SESSION['error_message']; ?>
                </div>
                <?php unset($_SESSION['error_message']); ?>
              <?php endif; ?>

              <h4>Estoque Atual: <span
                  class="badge bg-<?= ($produto->estoqueAtual > 0 ? 'green' : 'red') ?>"><?= $produto->estoqueAtual ?></span>
              </h4>
              <hr>

              <form id="stockForm" action="cadastrar_estoque.php" method="POST" novalidate>
                <input name="produto_id" value="<?= $produto->id ?>" type="hidden">

                <div class="form-group">
                  <label>Tipo de Operação *</label>
                  <div class="radio"><label><input type="radio" name="tipo_operacao" value="entrada" required>
                      Entrada</label></div>
                  <div class="radio"><label><input type="radio" name="tipo_operacao" value="saida" required> Saída</label>
                  </div>
                  <span class="help-block text-red" id="tipo_operacao_error"></span>
                </div>

                <div class="form-group">
                  <label for="quantidade">Quantidade *</label>
                  <input type="number" class="form-control" id="quantidade" name="quantidade" min="1" required>
                  <span class="help-block text-red" id="quantidade_error"></span>
                </div>

                <div class="form-group">
                  <label for="observacao">Observações (Opcional)</label>
                  <textarea class="form-control" id="observacao" name="observacao" rows="4" maxlength="500"></textarea>
                  <span class="help-block text-red" id="observacao_error"></span>
                </div>

                <a href="/" class="btn btn-default">Cancelar</a>
                <button type="submit" id="submitBtn" class="btn btn-primary" disabled>Confirmar</button>
              </form>
            </div><?php else: ?>
            <div class="box-header with-border">
              <h3 class="box-title">Produto não encontrado</h3>
            </div>
            <div class="box-body">
              <a href="/" class="btn btn-primary">Voltar</a>
            </div><?php endif; ?>
        </div>
      </section>
    </div>
  </div>
  <script src="https://adminlte.io/themes/AdminLTE/bower_components/jquery/dist/jquery.min.js"></script>
  <script src="https://adminlte.io/themes/AdminLTE/bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
  <script src="https://adminlte.io/themes/AdminLTE/dist/js/adminlte.min.js"></script>
  <script>
    $(document).ready(function () {
      // Elementos do formulário
      const form = $('#stockForm');
      const submitBtn = $('#submitBtn');
      const fields = {
        tipo_operacao: $('input[name="tipo_operacao"]'),
        quantidade: $('#quantidade'),
        observacao: $('#observacao')
      };
      const estoqueAtual = <?= $produto ? $produto->estoqueAtual : 0 ?>;

      // Função para validar um campo individualmente
      function validateField(field, fieldName) {
        const errorSpan = $('#' + fieldName + '_error');
        const value = field.val();
        let errorMessage = '';

        // Só mostra o erro se o campo já foi interagido
        if (!field.hasClass('interacted')) {
          errorSpan.text('');
          return true;
        }

        if (fieldName === 'tipo_operacao') {
          if (!$('input[name="tipo_operacao"]:checked').val()) {
            errorMessage = 'Por favor, selecione o tipo de operação.';
          }
        } else if (fieldName === 'quantidade') {
          if (!value) {
            errorMessage = 'O campo quantidade é obrigatório.';
          } else if (parseInt(value, 10) <= 0) {
            errorMessage = 'A quantidade deve ser um número positivo.';
          } else if ($('input[name="tipo_operacao"]:checked').val() === 'saida' && parseInt(value, 10) > estoqueAtual) {
            errorMessage = 'A saída não pode ser maior que o estoque atual (' + estoqueAtual + ').';
          }
        } else if (fieldName === 'observacao') {
          if (value.length > 500) {
            errorMessage = 'A observação não pode ter mais de 500 caracteres.';
          }
        }

        errorSpan.text(errorMessage);
        return !errorMessage;
      }

      // Função principal que valida o formulário inteiro
      function validateForm() {
        let isFormValid = true;
        for (const fieldName in fields) {
          // Para a validação geral, consideramos todos os campos, interagidos ou não
          const field = fields[fieldName];
          const errorSpan = $('#' + fieldName + '_error');
          const value = field.val();
          let isValid = true;

          if (fieldName === 'tipo_operacao' && !$('input[name="tipo_operacao"]:checked').val()) isValid = false;
          if (fieldName === 'quantidade' && (!value || parseInt(value, 10) <= 0)) isValid = false;
          if (fieldName === 'quantidade' && $('input[name="tipo_operacao"]:checked').val() === 'saida' && parseInt(value, 10) > estoqueAtual) isValid = false;
          if (fieldName === 'observacao' && value.length > 500) isValid = false;

          if (!isValid) isFormValid = false;
        }
        submitBtn.prop('disabled', !isFormValid);
      }

      // Adiciona ouvintes de eventos para validação em tempo real
      for (const fieldName in fields) {
        const field = fields[fieldName];

        field.on('blur', function () {
          $(this).addClass('interacted');
          validateField($(this), fieldName);
        });

        field.on('input change', function () {
          if ($(this).hasClass('interacted')) {
            validateField($(this), fieldName);
          }
          validateForm();
        });
      }

      // Listener específico para o evento de colar
      fields.observacao.on('paste', function () {
        // Adiciona um pequeno delay para permitir que o valor seja colado antes da validação
        setTimeout(() => {
          $(this).addClass('interacted');
          validateField($(this), 'observacao');
          validateForm();
        }, 100);
      });
    });
  </script>
</body>

</html>