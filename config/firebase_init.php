<?php
declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use Kreait\Firebase\Factory;
use Google\Cloud\Storage\Bucket;

// ======= CREDENCIALES =======
$serviceAccount = __DIR__ . '/firebase_credentials.json'; // tu JSON descargado desde Firebase
$databaseUrl    = 'https://orionis-166b8-default-rtdb.firebaseio.com/';

// ⚠️ Bucket EXACTO como aparece en Firebase Console
// Míralo en: Firebase → Storage → pestaña Archivos → la URL es <project-id>.appspot.com
$bucketName = 'orionis-166b8.appspot.com';

// ======= FACTORY =======
$factory = (new Factory())
  ->withServiceAccount($serviceAccount)
  ->withDatabaseUri($databaseUrl)
  ->withDefaultStorageBucket($bucketName);

// Objetos principales
$database = $factory->createDatabase();
$storage  = $factory->createStorage();
$auth     = $factory->createAuth();

// ======= HELPERS =======
function fb_database(): \Kreait\Firebase\Database {
  global $database;
  if (!$database) { throw new RuntimeException('Firebase Database no inicializado'); }
  return $database;
}

function fb_storage(): \Kreait\Firebase\Storage {
  global $storage;
  if (!$storage) { throw new RuntimeException('Firebase Storage no inicializado'); }
  return $storage;
}

function fb_bucket(): Bucket {
  return fb_storage()->getBucket();
}

function fb_auth(): \Kreait\Firebase\Auth {
  global $auth;
  if (!$auth) { throw new RuntimeException('Firebase Auth no inicializado'); }
  return $auth;
}

// ======= ALIAS LEGADO =======
$rtdb = $database;
