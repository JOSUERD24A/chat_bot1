<?php
declare(strict_types=1);

/** Base64 estándar (con padding correcto 0/1/2 '=') */
function b64std_encode(string $raw): string {
  return base64_encode($raw);
}

/** Base64 URL-safe SIN padding (para keys/rutas) */
function b64url_nopad_encode(string $raw): string {
  $std = base64_encode($raw);
  return rtrim(strtr($std, '+/', '-_'), '=');
}

/** Devuelve el padding que CORRESPONDE al raw: '', '=' o '==' */
function b64_padding_label_from_raw(string $raw): string {
  // strlen() en PHP cuenta bytes (lo que usa base64_encode)
  $rem = strlen($raw) % 3;
  if ($rem === 1) return '==';
  if ($rem === 2) return '=';
  return ''; // múltiplo de 3 -> sin '='
}

/** Normaliza cualquier variante (std/url, con/sin '=') a estándar + padding correcto */
function b64_normalize_to_std(string $s): string {
  $s = trim($s);
  if ($s === '') throw new InvalidArgumentException('Base64 vacío');
  $std = strtr($s, '-_', '+/');               // url-safe -> estándar
  $std = rtrim($std, '=');                    // quita padding extraño
  $pad = (4 - (strlen($std) % 4)) % 4;        // calcula padding justo
  if ($pad) $std .= str_repeat('=', $pad);
  $bin = base64_decode($std, true);
  if ($bin === false) throw new InvalidArgumentException('Base64 inválido');
  return base64_encode($bin);                  // forma canónica std + padding correcto
}

/** Empaqueta ambas variantes + info de padding calculada POR BYTES (correcta) */
function b64_pack(string $raw): array {
  $std = base64_encode($raw);
  $url = rtrim(strtr($std, '+/', '-_'), '=');
  return [
    'std'       => $std,                         // estándar (con '=' si corresponde)
    'url'       => $url,                         // url-safe sin '='
    'pad_label' => b64_padding_label_from_raw($raw), // '', '=', '=='
  ];
}

/** Versión para email (valida + lower + trim) */
function b64_pack_from_email(string $email): array {
  $lower = strtolower(trim($email));
  if (!filter_var($lower, FILTER_VALIDATE_EMAIL)) {
    throw new InvalidArgumentException('Correo inválido');
  }
  return b64_pack($lower);
}
