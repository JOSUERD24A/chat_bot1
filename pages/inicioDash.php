<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }

// Ajusta BASE_URL según tu proyecto real
// Si tu carpeta es http://localhost/chat_bot deja esto así:
define('BASE_URL', '/chat_bot');
define('ASSETS',   BASE_URL . '/assets');
define('PAGES',    BASE_URL . '/pages');

if (!empty($_SESSION['user_id'])) {
  header('Location: ' . PAGES . '/dashboard.php');
  exit;
}

$errorMessage  = $_SESSION['error_login']   ?? '';
$accessDenied  = $_SESSION['access_denied'] ?? '';
unset($_SESSION['error_login'], $_SESSION['access_denied']);
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>FII - ChatBot Universitario | Login</title>

  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link id="pagestyle" href="<?= ASSETS ?>/css/soft-ui-dashboard.css?v=1.1.0" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    :root{
      --primary:#1d4ed8;        /* azul FII */
      --primary-soft:#dbeafe;   /* azul clarito */
      --accent:#f97316;         /* naranja UG */
      --bg:#f3f4f6;
      --text:#0f172a;
      --muted:#6b7280;
      --radius-card:26px;
      --radius-inner:22px;
      --radius-input:14px;
    }

    *{ box-sizing:border-box; }

    html,body{
      height:100%;
      margin:0;
      padding:0;
    }

    body{
      font-family:'Poppins',sans-serif;
      background:
        radial-gradient(circle at 0% 0%, rgba(37,99,235,.16), transparent 60%),
        radial-gradient(circle at 100% 100%, rgba(249,115,22,.18), transparent 60%),
        var(--bg);
      display:flex;
      align-items:center;
      justify-content:center;
      padding:18px;
      color:var(--text);
      overflow-x:hidden;
      position:relative;
    }

    /* Fondo tipo engranajes/schematics */
    .gears-bg{
      position:fixed;
      inset:0;
      pointer-events:none;
      opacity:.09;
      background-image:
        url("data:image/svg+xml,%3Csvg width='160' height='160' viewBox='0 0 160 160' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%231d4ed8'%3E%3Cpath d='M80 42a18 18 0 100 36 18 18 0 000-36zm0-10a4 4 0 014 4v6.3a26 26 0 0110.7 4.4l4.6-4.6a4 4 0 015.7 0l5.7 5.7a4 4 0 010 5.7l-4.6 4.6A26 26 0 01124 76h6a4 4 0 014 4v8a4 4 0 01-4 4h-6.3a26 26 0 01-4.4 10.7l4.6 4.6a4 4 0 010 5.7l-5.7 5.7a4 4 0 01-5.7 0l-4.6-4.6A26 26 0 0184 122v6a4 4 0 01-4 4h-8a4 4 0 01-4-4v-6.3a26 26 0 01-10.7-4.4l-4.6 4.6a4 4 0 01-5.7 0l-5.7-5.7a4 4 0 010-5.7l4.6-4.6A26 26 0 0136 92H30a4 4 0 01-4-4v-8a4 4 0 014-4h6.3a26 26 0 014.4-10.7l-4.6-4.6a4 4 0 010-5.7l5.7-5.7a4 4 0 015.7 0l4.6 4.6A26 26 0 0172 42.3V36a4 4 0 014-4h8z'/%3E%3C/g%3E%3C/svg%3E");
      background-size:260px 260px;
    }

    .brand-top{
      position:fixed;
      left:20px;
      top:14px;
      display:flex;
      align-items:center;
      gap:10px;
      z-index:3;
    }
    .brand-top img{
      width:40px;
      height:40px;
      border-radius:999px;
      background:white;
      object-fit:contain;
      box-shadow:0 6px 16px rgba(15,23,42,.28);
      padding:3px;
    }
    .brand-top div{
      display:flex;
      flex-direction:column;
      gap:2px;
    }
    .brand-top .uni{
      font-weight:600;
      font-size:.78rem;
      text-transform:uppercase;
      letter-spacing:.14em;
      color:#4b5563;
    }
    .brand-top .facu{
      font-weight:700;
      font-size:.9rem;
      color:#111827;
    }

    .card-main{
      position:relative;
      z-index:2;
      width:100%;
      max-width:980px;
      background:white;
      border-radius:32px;
      box-shadow:0 26px 60px rgba(15,23,42,.16);
      padding:26px 26px 24px;
      display:grid;
      grid-template-columns:minmax(0,1.1fr) minmax(0,1.1fr);
      gap:28px;
      overflow:hidden;
    }
    @media (max-width: 830px){
      .card-main{
        grid-template-columns:1fr;
        max-width:520px;
      }
    }
    @media (max-width: 575px){
      body{ padding:14px; }
      .card-main{ padding:20px 18px 18px; border-radius:26px; }
    }

    /* Lado izquierdo */
    .left-header{
      display:flex;
      align-items:flex-start;
      gap:14px;
      margin-bottom:10px;
    }
    .left-header-badge{
      width:46px;
      height:46px;
      border-radius:18px;
      background:linear-gradient(135deg,#1d4ed8,#0ea5e9);
      display:flex;
      align-items:center;
      justify-content:center;
      color:white;
      font-size:1.55rem;
      box-shadow:0 12px 30px rgba(37,99,235,.5);
    }
    .left-header h1{
      margin:0;
      font-size:1.7rem;
      font-weight:800;
      color:#111827;
    }
    .left-header h1 span{
      color:var(--primary);
    }
    .left-header p{
      margin:4px 0 0;
      font-size:.9rem;
      color:var(--muted);
      max-width:380px;
    }

    .left-info-box{
      margin-top:14px;
      border-radius:26px;
      background:linear-gradient(135deg,#1d4ed8,#0f766e);
      padding:18px 18px 16px;
      color:white;
      position:relative;
      overflow:hidden;
    }
    .left-info-box::after{
      content:"";
      position:absolute;
      width:210px;
      height:210px;
      border-radius:50%;
      background:rgba(15,23,42,.12);
      right:-60px;
      bottom:-70px;
    }
    .left-info-box h3{
      margin:0 0 6px;
      font-size:1.05rem;
      font-weight:800;
    }
    .left-info-box p{
      margin:0 0 10px;
      font-size:.86rem;
    }
    .left-items{
      display:flex;
      flex-wrap:wrap;
      gap:8px;
      margin-top:6px;
      font-size:.8rem;
    }
    .left-chip{
      padding:5px 10px;
      border-radius:999px;
      background:rgba(15,23,42,.35);
      backdrop-filter:blur(6px);
      display:flex;
      align-items:center;
      gap:6px;
    }

    .left-footer-badge{
      margin-top:14px;
      display:inline-flex;
      align-items:center;
      gap:8px;
      padding:7px 12px;
      border-radius:999px;
      background:var(--primary-soft);
      color:#1e40af;
      font-size:.8rem;
      font-weight:600;
    }
    .dot{
      width:8px;
      height:8px;
      border-radius:999px;
      background:#22c55e;
      box-shadow:0 0 0 4px rgba(34,197,94,.3);
    }

    /* LOGIN derecho */
    .login-inner{
      background:radial-gradient(circle at 0% 0%,rgba(59,130,246,.38),transparent 55%),
                 radial-gradient(circle at 100% 100%,rgba(15,118,110,.45),transparent 55%),
                 #020617;
      border-radius:var(--radius-inner);
      padding:20px 22px 18px;
      color:#e5e7eb;
      position:relative;
      box-shadow:0 18px 45px rgba(15,23,42,.7);
      overflow:hidden;
    }

    .login-head small{
      text-transform:uppercase;
      font-size:.7rem;
      letter-spacing:.18em;
      color:#bfdbfe;
      font-weight:700;
    }
    .login-head h2{
      margin:4px 0 4px;
      font-size:1.4rem;
      font-weight:800;
      color:#f9fafb;
    }
    .login-head p{
      margin:0 0 14px;
      font-size:.86rem;
      color:#9ca3af;
    }

    .label-row{
      display:flex;
      justify-content:space-between;
      align-items:center;
      margin-bottom:4px;
      font-size:.85rem;
    }
    .label-row span{
      font-weight:600;
      color:#e5e7eb;
    }
    .label-row small{
      font-size:.7rem;
      color:#9ca3af;
      text-transform:uppercase;
      letter-spacing:.08em;
    }

    .field{
      position:relative;
      margin-bottom:11px;
    }
    .input{
      width:100%;
      border-radius:var(--radius-input);
      padding:11px 13px;
      border:none;
      outline:none;
      background:rgba(15,23,42,.92);
      border:1px solid rgba(148,163,184,.7);
      color:#e5e7eb;
      font-size:.9rem;
      box-shadow:inset 0 0 0 1px rgba(15,23,42,.9);
    }
    .input::placeholder{
      color:#94a3b8;
    }
    .input:focus{
      border-color:var(--accent);
      box-shadow:0 0 0 1px rgba(249,115,22,.9);
      background:rgba(15,23,42,.98);
    }

    .toggle-pass{
      position:absolute;
      right:10px;
      top:50%;
      transform:translateY(-50%);
      border:none;
      background:transparent;
      color:#cbd5f5;
      font-size:1.1rem;
      cursor:pointer;
      opacity:.85;
    }
    .toggle-pass:hover{ opacity:1; }

    .remember-row{
      display:flex;
      justify-content:space-between;
      align-items:center;
      font-size:.78rem;
      margin-bottom:10px;
      color:#9ca3af;
    }
    .remember-row a{
      color:#a5b4fc;
      text-decoration:none;
      font-weight:500;
    }
    .remember-row a:hover{ text-decoration:underline; }

    .btn-login{
      width:100%;
      border:none;
      border-radius:16px;
      padding:12px 16px;
      margin-top:2px;
      background:linear-gradient(120deg,#1d4ed8,#0ea5e9);
      color:#eff6ff;
      font-weight:700;
      font-size:.96rem;
      display:flex;
      align-items:center;
      justify-content:center;
      gap:8px;
      cursor:pointer;
      box-shadow:0 18px 32px rgba(37,99,235,.7);
      transition:transform .07s ease, box-shadow .1s ease, filter .07s ease;
    }
    .btn-login span.icon{
      font-size:1.2rem;
    }
    .btn-login:hover{
      filter:brightness(1.05);
    }
    .btn-login:active{
      transform:translateY(1px);
      box-shadow:0 12px 24px rgba(37,99,235,.8);
    }

    .login-footer{
      margin-top:10px;
      text-align:center;
      font-size:.75rem;
      color:#9ca3af;
    }
    .login-footer strong{
      color:#e5e7eb;
    }

    /* Evitar que la página se mueva cuando aparece SweetAlert */
    html.swal2-shown,
    body.swal2-shown{
      padding-right: 0 !important;
      overflow-y: hidden !important;
    }
    .swal2-container{
      padding: 0 !important;
    }
  </style>
</head>
<body>

<div class="gears-bg"></div>

<div class="brand-top">
  <!-- pon tu escudo en assets/img/escudo_fii.png -->
  <img src="<?= ASSETS ?>/img/escudo_fii.png" alt="FII UG" onerror="this.style.display='none'">
  <div>
    <span class="uni">Universidad de Guayaquil</span>
    <span class="facu">Facultad de Ingeniería Industrial</span>
  </div>
</div>

<div class="card-main">

  <!-- LADO IZQUIERDO -->
  <section>
    <div class="left-header">
      <div class="left-header-badge">🤖</div>
      <div>
        <h1>Panel académico <span>inteligente</span></h1>
        <p>Administra la información del ChatBot de la facultad: anuncios, eventos y respuestas frecuentes para tus estudiantes.</p>
      </div>
    </div>

    <div class="left-info-box">
      <h3>ChatBot FII · Centro de control</h3>
      <p>Desde este panel podrás actualizar las respuestas, registrar noticias de última hora y gestionar horarios clave para la comunidad estudiantil.</p>
      <div class="left-items">
        <div class="left-chip">📢 <span>Noticias académicas</span></div>
        <div class="left-chip">📆 <span>Calendario y eventos</span></div>
        <div class="left-chip">❓ <span>Preguntas frecuentes</span></div>
      </div>
    </div>

    <div class="left-footer-badge">
      <span class="dot"></span>
      <span>Acceso exclusivo para personal autorizado de la facultad</span>
    </div>
  </section>

  <!-- LADO DERECHO: LOGIN -->
  <section class="login-inner">
    <div class="login-head">
      <small>Acceso</small>
      <h2>Inicia sesión en el panel</h2>
      <p>Autentícate con tus credenciales administrativas para gestionar el ChatBot de la FII.</p>
    </div>

    <form method="POST" action="<?= PAGES ?>/procesar_login.php" id="formLogin" autocomplete="off">
      <div class="label-row">
        <span>Correo institucional</span>
        <small>usuario</small>
      </div>
      <div class="field">
        <input 
          type="email"
          class="input"
          id="email"
          name="email"
          placeholder="admin@gmail.com"
          autocomplete="username"
          required
          autofocus
        >
      </div>

      <div class="label-row">
        <span>Contraseña</span>
        <small>mínimo 6 caracteres</small>
      </div>
      <div class="field">
        <input 
          type="password"
          class="input"
          id="password"
          name="password"
          placeholder="••••••••"
          autocomplete="current-password"
          required
        >
        <button type="button" class="toggle-pass" onclick="togglePassword()" aria-label="Mostrar/ocultar contraseña">👁</button>
      </div>

      <div class="remember-row">
        <span>⚙️ Mantén tu sesión segura</span>
        <a href="#">¿Olvidaste tu contraseña?</a>
      </div>

      <button type="submit" class="btn-login" id="btnLogin">
        <span class="icon">🔐</span>
        <span>Ingresar al panel</span>
      </button>

      <div class="login-footer">
        © <?= date('Y'); ?> <strong>ChatBot FII - Universidad de Guayaquil</strong>.
      </div>
    </form>
  </section>

</div>

<?php if (!empty($errorMessage)): ?>
  <script>
    Swal.fire({
      icon:'error',
      title:'No se pudo iniciar sesión',
      text:<?= json_encode($errorMessage); ?>,
      confirmButtonColor:'#1d4ed8',
      confirmButtonText:'Entendido'
    });
  </script>
<?php elseif (!empty($accessDenied)): ?>
  <script>
    Swal.fire({
      icon:'warning',
      title:'Acceso denegado',
      text:<?= json_encode($accessDenied); ?>,
      confirmButtonColor:'#1d4ed8',
      confirmButtonText:'Aceptar'
    });
  </script>
<?php endif; ?>

<script>
  function togglePassword(){
    const input = document.getElementById('password');
    input.type = input.type === 'password' ? 'text' : 'password';
  }

  document.getElementById('formLogin').addEventListener('submit', function(e){
    const btn = document.getElementById('btnLogin');
    btn.disabled = true;
    btn.style.opacity = .8;

    Swal.fire({
      title: 'Verificando credenciales…',
      text: 'Por favor espera un momento',
      allowOutsideClick: false,
      backdrop: true,
      scrollbarPadding: false,
      heightAuto: false,
      didOpen: () => {
        Swal.showLoading();
      }
    });
  });
</script>

</body>
</html>
