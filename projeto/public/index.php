<?php
/**
 * Core Router - Micro-Framework Start Kit
 */

// Buffering para evitar problemas com headers
ob_start();

// Configurações de Erro (Desenvolvimento)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Sessão
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Carrega dependências core
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

// Roteamento Simples via ?page=
$request = $_GET['page'] ?? 'home';
$request = trim($request, '/');

// Diretórios Base
$base_pages = __DIR__ . '/../pages/';
$layout = true;
$file_to_include = '';

// Lógica de Roteamento
if ($request == 'login' || $request == 'logout') {
    $layout = false;
    $file_to_include = $base_pages . "auth/{$request}.php";
} elseif (str_starts_with($request, 'admin/')) {
    // Exemplo de proteção de rota
    // if (!isAdmin()) { header("Location: ?page=login"); exit; }
    $subpage = str_replace('admin/', '', $request);
    $file_to_include = $base_pages . "admin/{$subpage}.php";
} else {
    // Rotas Públicas (Site)
    $page_name = ($request == 'home' || $request == '') ? 'home' : $request;
    $file_to_include = $base_pages . "site/{$page_name}.php";
}

// Renderização
if (file_exists($file_to_include)) {
    if ($layout) include __DIR__ . '/../includes/header.php';
    include $file_to_include;
    if ($layout) include __DIR__ . '/../includes/footer.php';
} else {
    // 404
    if ($layout) include __DIR__ . '/../includes/header.php';
    echo "<div style='padding: 50px; text-align: center; font-family: sans-serif;'>";
    echo "<h1 style='font-size: 72px; color: #ccc;'>404</h1>";
    echo "<p>Página não encontrada: <strong>$request</strong></p>";
    echo "</div>";
    if ($layout) include __DIR__ . '/../includes/footer.php';
}

ob_end_flush();
