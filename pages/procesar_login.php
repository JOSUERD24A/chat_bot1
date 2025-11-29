<?php
// /chat_bot/pages/procesar_login.php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../config/firebase_init.php';

function back_with_error(string $msg): void {
    $_SESSION['error_login'] = $msg;
    header('Location: ./inicioDash.php');
    exit;
}

$email    = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($email === '' || $password === '') {
    back_with_error('Ingresa tu correo y contraseña institucional.');
}

try {
    // 1) Login con Firebase Auth (proyecto chatbotuni)
    $signIn = fb_auth()->signInWithEmailAndPassword($email, $password);
    $data   = $signIn->data();
    $uid    = $data['localId'] ?? null;

    if (!$uid) {
        back_with_error('No se pudo obtener el usuario desde Firebase.');
    }

    // Aquí más adelante puedes validar roles (admin, coordinador, etc.)

    session_regenerate_id(true);

    $_SESSION['user_id']      = $uid;
    $_SESSION['user_email']   = $email;
    $_SESSION['user_name']    = $email;
    $_SESSION['firebase_uid'] = $uid;
    $_SESSION['uid']          = $uid;

    header('Location: ./dashboard.php');
    exit;

} catch (\Kreait\Firebase\Exception\Auth\InvalidPassword $e) {
    back_with_error('Correo o contraseña incorrectos.');
} catch (\Kreait\Firebase\Exception\Auth\UserNotFound $e) {
    back_with_error('Correo o contraseña incorrectos.');
} catch (Throwable $e) {
    $msg = $e->getMessage();
    if (stripos($msg, 'INVALID_LOGIN_CREDENTIALS') !== false) {
        back_with_error('Correo o contraseña incorrectos.');
    } else {
        back_with_error('Error al iniciar sesión. Intenta nuevamente más tarde.');
    }
}
