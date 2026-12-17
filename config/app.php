<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/database.php';
define('BASE_URL', '/jelajah-sumut');
function e($value) { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function redirect($path) { header('Location: ' . BASE_URL . $path); exit; }
function user() { return $_SESSION['user'] ?? null; }
function require_login() { if (!user()) redirect('/login.php'); }
function is_admin() { return user() && user()['role'] === 'admin'; }
function is_staff() { return is_admin(); }
function require_role($roles) {
    require_login();
    if (!in_array(user()['role'], (array)$roles, true)) { http_response_code(403); exit('Akses tidak diizinkan.'); }
}
function flash($key, $message = null) {
    if ($message !== null) { $_SESSION['flash'][$key] = $message; return; }
    $value = $_SESSION['flash'][$key] ?? null; unset($_SESSION['flash'][$key]); return $value;
}
function slugify($text) {
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-') ?: 'destinasi';
}
