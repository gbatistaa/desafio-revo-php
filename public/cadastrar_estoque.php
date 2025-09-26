<?php
session_start();
require_once __DIR__ . '/../bootstrap.php';

use App\Model;

// Garante que o acesso seja feito apenas via método POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Location: /');
  exit;
}

// --- Recuperação e Limpeza dos Dados ---
$produto_id = filter_input(INPUT_POST, 'produto_id', FILTER_VALIDATE_INT);
$tipo_operacao = $_POST['tipo_operacao'] ?? null;
$quantidade = filter_input(INPUT_POST, 'quantidade', FILTER_VALIDATE_INT);
$observacao = trim($_POST['observacao'] ?? '');

$errors = [];
$redirect_url = $produto_id ? "/editar_estoque.php?id=$produto_id" : "/";

// --- Validação no Servidor ---

if (!$produto_id) {
  $errors[] = "ID do produto inválido.";
}
if (empty($tipo_operacao) || !in_array($tipo_operacao, ['entrada', 'saida'])) {
  $errors[] = "Tipo de operação é obrigatório.";
}
if ($quantidade === false || $quantidade <= 0) {
  $errors[] = "A quantidade deve ser um número inteiro positivo.";
}
if (mb_strlen($observacao) > 500) {
  $errors[] = "A observação não pode exceder 500 caracteres.";
}

// Se houver erros básicos, redireciona imediatamente
if (!empty($errors)) {
  $_SESSION['error_message'] = implode('<br>', $errors);
  header("Location: " . $redirect_url);
  exit;
}

$produto = Model\Produto::find($produto_id);

if (!$produto) {
  $errors[] = "Produto não encontrado.";
} else {
  // Validação principal do backend
  if ($tipo_operacao === 'saida' && $quantidade > $produto->estoqueAtual) {
    $errors[] = "Não pode existir uma saída de estoque maior do que o que está disponível (" . $produto->estoqueAtual . ").";
  }
}

// Se após todas as checagens houver erros, redireciona com a mensagem
if (!empty($errors)) {
  $_SESSION['error_message'] = implode('<br>', $errors);
  header("Location: " . $redirect_url);
  exit;
}

// --- Persistência no Banco de Dados ---

try {
  // A quantidade é negativa se for uma saída
  $db_quantidade = ($tipo_operacao === 'entrada') ? $quantidade : -$quantidade;

  Model\Estoque::create([
    'produto_id' => $produto_id,
    'quantidade' => $db_quantidade,
    'observacao' => !empty($observacao) ? $observacao : null,
  ]);

  $_SESSION['success_message'] = "Estoque do produto '" . htmlspecialchars($produto->nome) . "' atualizado com sucesso!";
  header("Location: /");
  exit;

} catch (\Exception $e) {
  // Em um ambiente de produção, seria ideal logar o erro
  // error_log($e->getMessage());
  $_SESSION['error_message'] = "Ocorreu um erro inesperado ao salvar os dados. Por favor, tente novamente.";
  header("Location: " . $redirect_url);
  exit;
}
