<?php
// sidebar.php
$__parts     = explode('/', trim($_SERVER['PHP_SELF'], '/'));
$__project   = $__parts[0] ?? '';
$BASE_PAGES  = '/' . $__project . '/pages';

function nav_active(string $needle): string {
  $uri = $_SERVER['REQUEST_URI'] ?? '';
  return (stripos($uri, $needle) !== false) ? ' active' : '';
}
?>

<style>
  :root{
    /* Paleta FII (azules/naranja) */
    --fii-primary:#1d4ed8;
    --fii-primary-soft:#dbeafe;
    --fii-secondary:#0ea5e9;
    --fii-bg-sidebar:#020617;
  }

  #sidenav-main{
    background:
      radial-gradient(circle at 0% 0%, rgba(37,99,235,.25), transparent 60%),
      radial-gradient(circle at 100% 100%, rgba(14,165,233,.25), transparent 70%),
      var(--fii-bg-sidebar) !important;
    color:#e5e7eb;
    box-shadow:0 18px 45px rgba(0,0,0,.55);
    border-radius:24px !important;
    border:none;
    overflow:hidden;
  }

  .sidenav-header{
    padding:18px 18px 10px;
  }

  .sidenav-header .navbar-brand{
    display:flex;
    align-items:center;
    gap:10px;
  }

  .sidenav-header img{
    height:34px;
    width:34px;
    border-radius:999px;
    object-fit:contain;
    background:#ffffff;
    box-shadow:0 6px 14px rgba(0,0,0,.45);
    padding:2px;
  }

  .sidenav-header span{
    color:#e5e7eb;
    font-weight:800;
    letter-spacing:.03em;
    font-size:.9rem;
  }

  .sidenav-header small{
    display:block;
    margin-top:2px;
    font-size:.7rem;
    text-transform:uppercase;
    letter-spacing:.18em;
    color:#bfdbfe;
  }

  hr.horizontal.dark{
    border-color:rgba(15,23,42,.65)!important;
    margin:6px 18px 10px;
  }

  #sidenav-collapse-main{
    padding:6px 10px 16px;
  }

  .nav-section-title{
    padding:0 10px;
    margin:6px 0 4px;
    font-size:.7rem;
    text-transform:uppercase;
    letter-spacing:.16em;
    color:rgba(191,219,254,.8);
    font-weight:600;
  }

  #sidenav-main .navbar-nav{
    padding-left:0;
  }

  #sidenav-main .nav-item{
    margin:2px 0;
  }

  #sidenav-main .nav-link{
    border-radius:14px;
    margin:3px 6px;
    padding:8px 10px;
    display:flex;
    align-items:center;
    font-weight:500;
    font-size:.86rem;
    color:#e5e7eb;
    transition:background .12s ease, color .12s ease, transform .08s ease;
  }

  #sidenav-main .nav-link:hover{
    background:rgba(37,99,235,.22);
    color:#f9fafb;
    transform:translateY(-1px);
  }

  #sidenav-main .nav-link.active{
    background:rgba(37,99,235,.32);
    color:#e0f2fe;
  }

  #sidenav-main .icon{
    width:34px;
    height:34px;
    border-radius:12px;
    margin-right:10px;
    background:linear-gradient(135deg,var(--fii-primary),var(--fii-secondary));
    display:flex;
    align-items:center;
    justify-content:center;
    box-shadow:0 10px 18px rgba(37,99,235,.55);
    flex-shrink:0;
  }

  #sidenav-main .icon i{
    font-size:16px;
    color:#e5e7eb;
  }
</style>

<aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 my-3 fixed-start ms-3 bg-white" id="sidenav-main">
  <div class="sidenav-header">
    <a class="navbar-brand m-0" href="<?= $BASE_PAGES ?>/dashboard.php">
      <!-- escudo de la FII -->
      <img src="../assets/img/escudo_fii.png" alt="FII" onerror="this.style.display='none'">
      <div>
        <span>ChatBot FII</span>
        <small>panel admin</small>
      </div>
    </a>
  </div>

  <hr class="horizontal dark mt-0">

  <div class="collapse navbar-collapse w-auto" id="sidenav-collapse-main">
    <div class="nav-section-title">Principal</div>
    <ul class="navbar-nav">

      <!-- 🔹 PRIMER ITEM: Preguntas frecuentes -->
     
     <!-- Preguntas (FAQ) -->
      <li class="nav-item">
        <a class="nav-link<?= nav_active('/dashboard.php') ?>" href="<?= $BASE_PAGES ?>/dashboard.php">
          <div class="icon">
            <i class="fa-regular fa-circle-question"></i>
          </div>
          <span class="nav-link-text">Preguntas</span>
        </a>
      </li>

 <!-- Preguntas no respondidas -->
      <li class="nav-item">
        <a class="nav-link<?= nav_active('/preguntas_no_respondidas.php') ?>" href="<?= $BASE_PAGES ?>/preguntas_no_respondidas.php">
          <div class="icon">
            <i class="fa-solid fa-inbox"></i>
          </div>
          <span class="nav-link-text">Preguntas no respondidas</span>
        </a>
      </li>


            <!-- Eventos de la facultad -->
      <li class="nav-item">
        <a class="nav-link<?= nav_active('/eventos_facultad.php') ?>" href="<?= $BASE_PAGES ?>/eventos_facultad.php">
          <div class="icon">
            <i class="fa-solid fa-calendar-days"></i>
          </div>
          <span class="nav-link-text">Eventos de la facultad</span>
        </a>
      </li>

      <!-- Más secciones luego (eventos, noticias, horarios, etc.) -->

    </ul>
  </div>
</aside>
