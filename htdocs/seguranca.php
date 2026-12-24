<?php
// Funcoes de seguranca usadas pelas paginas. Inclua antes de qualquer HTML.

session_start(['cookie_httponly' => true, 'cookie_samesite' => 'Lax']);

if (empty($_SESSION['csrf'])) {
  $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

// Escapa um valor para uso em HTML (evita XSS)
function escapa($valor) {
  if (is_scalar($valor) || (is_object($valor) && method_exists($valor, '__toString'))) {
    return htmlspecialchars((string) $valor, ENT_QUOTES, 'UTF-8');
  }
  return '';
}

// Campo escondido que todo formulario que altera dados deve ter
function campoCsrf() {
  return '<input type="hidden" name="csrf" value="' . escapa($_SESSION['csrf']) . '"/>';
}

// Recusa um POST que nao veio de um formulario desta aplicacao (evita CSRF)
function verificaCsrf() {
  $token = isset($_POST['csrf']) ? $_POST['csrf'] : '';
  if (!is_string($token) || !hash_equals($_SESSION['csrf'], $token)) {
    http_response_code(403);
    exit('Requisicao invalida, recarregue o formulario e tente de novo.');
  }
}
