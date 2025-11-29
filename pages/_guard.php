<?php
// pages/_guard.php
declare(strict_types=1);

// === Base para enlaces absolutos a /<proyecto>/pages ===
if (!isset($BASE_PAGES)) {
  $parts      = explode('/', trim($_SERVER['PHP_SELF'] ?? '', '/'));
  $project    = $parts[0] ?? '';
  $BASE_PAGES = '/' . $project . '/pages';
}

// === Sesión (sin duplicar) ===
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

// (Opcional) Zona horaria y modo dev
date_default_timezone_set('America/Mexico_City');
// error_reporting(E_ALL); ini_set('display_errors', '1');

// (Opcional) chequeo de login básico
// if (empty($_SESSION['user_id'])) {
//   header('Location: ' . dirname($BASE_PAGES) . '/index.php');
//   exit;
// }
