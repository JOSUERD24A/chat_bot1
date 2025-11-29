<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user_id'])) {
    header('Location: ./inicioDash.php');
    exit;
}

$userName = $_SESSION['user_name']  ?? 'Usuario';
$userMail = $_SESSION['user_email'] ?? '';

function h($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Preguntas no respondidas | ChatBot FII</title>

  <link href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700,800" rel="stylesheet" />
  <link href="../assets/css/nucleo-icons.css" rel="stylesheet" />
  <link href="../assets/css/nucleo-svg.css" rel="stylesheet" />
  <link id="pagestyle" href="../assets/css/soft-ui-dashboard.css?v=1.1.0" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    :root{
      --fii-primary:#1d4ed8;
      --fii-secondary:#0ea5e9;
      --fii-soft:#dbeafe;
    }

    body.bg-gray-100{
      background:
        radial-gradient(circle at 0% 0%, rgba(37,99,235,.26), transparent 60%),
        radial-gradient(circle at 100% 100%, rgba(249,115,22,.22), transparent 60%),
        #e5e7eb !important;
      position:relative;
    }

    body.bg-gray-100::before{
      content:"";
      position:fixed;
      inset:0;
      pointer-events:none;
      opacity:.10;
      background-image:
        url("data:image/svg+xml,%3Csvg width='160' height='160' viewBox='0 0 160 160' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='%231d4ed8'%3E%3Cpath d='M80 42a18 18 0 100 36 18 18 0 000-36zm0-10a4 4 0 014 4v6.3a26 26 0 0110.7 4.4l4.6-4.6a4 4 0 015.7 0l5.7 5.7a4 4 0 010 5.7l-4.6 4.6A26 26 0 01124 76h6a4 4 0 014 4v8a4 4 0 01-4 4h-6.3a26 26 0 01-4.4 10.7l4.6 4.6a4 4 0 010 5.7l-5.7 5.7a4 4 0 01-5.7 0l-4.6-4.6A26 26 0 0184 122v6a4 4 0 01-4 4h-8a4 4 0 01-4-4v-6.3a26 26 0 01-10.7-4.4l-4.6 4.6a4 4 0 01-5.7 0l-5.7-5.7a4 4 0 010-5.7l4.6-4.6A26 26 0 0136 92H30a4 4 0 01-4-4v-8a4 4 0 014-4h6.3a26 26 0 014.4-10.7l-4.6-4.6a4 4 0 010-5.7l5.7-5.7a4 4 0 015.7 0l4.6 4.6A26 26 0 0172 42.3V36a4 4 0 014-4h8z'/%3E%3C/g%3E%3C/svg%3E");
      background-size:260px 260px;
      z-index:-1;
    }

    .card-main{
      border-radius:24px;
      box-shadow:0 22px 45px rgba(15,23,42,.16);
      border:none;
    }

    .card-header-fii{
      border-bottom:none;
      padding:18px 22px 8px;
    }

    .card-header-fii h6{
      font-weight:700;
      color:#0f172a;
    }

    .card-sub{
      font-size:.86rem;
      color:#6b7280;
    }

    .badge-rol{
      font-size:.7rem;
      text-transform:uppercase;
      letter-spacing:.14em;
      background:rgba(37,99,235,.08);
      color:#1d4ed8;
      border-radius:999px;
      padding:3px 10px;
      font-weight:600;
    }

    .table-questions thead th{
      font-size:.75rem;
      text-transform:uppercase;
      letter-spacing:.08em;
      color:#6b7280;
      border-bottom:1px solid rgba(148,163,184,.4);
    }

    .table-questions tbody td{
      font-size:.88rem;
      vertical-align:middle;
    }

    .pill-status{
      display:inline-flex;
      align-items:center;
      gap:6px;
      padding:4px 10px;
      border-radius:999px;
      font-size:.78rem;
      font-weight:600;
    }
    .pill-status.pending{
      background:#fee2e2;
      color:#b91c1c;
    }
    .pill-status.done{
      background:#dcfce7;
      color:#15803d;
    }

    .btn-outline{
      border-radius:999px;
      border:1px solid rgba(37,99,235,.35);
      color:#1d4ed8;
      font-size:.8rem;
      padding:5px 11px;
      background:rgba(37,99,235,.04);
    }
    .btn-outline:hover{
      background:rgba(37,99,235,.12);
      color:#1d4ed8;
    }

    .modal-fii .modal-content{
      border-radius:22px;
      border:none;
      box-shadow:0 18px 40px rgba(15,23,42,.35);
    }
    .modal-fii .modal-header{
      border-bottom:none;
      padding-bottom:4px;
    }
    .modal-fii label{
      font-size:.85rem;
      font-weight:600;
      color:#111827;
    }
    .modal-fii .form-control{
      font-size:.9rem;
    }
  </style>
</head>

<body class="g-sidenav-show bg-gray-100">
  <?php require_once __DIR__ . '/sidebar.php'; ?>
  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
    <?php require_once __DIR__ . '/header.php'; ?>

    <div class="container-fluid py-4">
      <div class="row">
        <div class="col-12">
          <div class="card card-main">
            <div class="card-header card-header-fii d-flex align-items-center justify-content-between">
              <div>
                <h6 class="mb-1">Preguntas no respondidas</h6>
                <div class="card-sub">
                  Aquí ves las consultas que el ChatBot no pudo responder. <br>
                  Bienvenido, <?= h($userName) ?> · <span class="badge-rol">Acceso administrador</span>
                </div>
              </div>
            </div>

            <div class="card-body px-3 pt-2 pb-3">
              <p class="text-sm text-muted mb-2">
                Cuando una pregunta llega aquí, puedes escribir la respuesta y la enviaremos automáticamente a
                <strong>FAQs</strong>, para que el ChatBot la utilice la próxima vez.
              </p>

              <div class="table-responsive">
                <table class="table align-items-center mb-0 table-questions">
                  <thead>
                    <tr>
                      <th style="width:50px">#</th>
                      <th>Pregunta</th>
                      <th style="width:160px">Fecha</th>
                      <th style="width:140px">Estado</th>
                      <th style="width:150px" class="text-center">Acciones</th>
                    </tr>
                  </thead>
                  <tbody id="tbody-preguntas">
                    <!-- Se llena desde Firebase -->
                  </tbody>
                </table>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>

    <?php require_once __DIR__ . '/footer.php'; ?>
  </main>

  <!-- MODAL: responder pregunta -->
  <div class="modal fade modal-fii" id="modalResponder" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">
            <i class="fa-regular fa-circle-question me-2 text-primary"></i>
            Responder pregunta del estudiante
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <form id="formRespuesta">
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label">Pregunta</label>
              <textarea class="form-control" id="rPregunta" rows="2" readonly></textarea>
            </div>
            <div class="mb-3">
              <label for="rRespuesta" class="form-label">Respuesta</label>
              <textarea class="form-control" id="rRespuesta" rows="4" placeholder="Escribe la respuesta que el ChatBot enviará al estudiante..." required></textarea>
            </div>
            <div class="mb-2">
              <label for="rCategoria" class="form-label">Categoría (opcional)</label>
              <input type="text" class="form-control" id="rCategoria" placeholder="Ej: matrículas, horarios, evaluaciones">
            </div>
            <input type="hidden" id="rIdPregunta">
            <small class="text-muted">
              Al guardar, crearemos una entrada en <code>/faqs</code> y marcaremos la pregunta como <strong>respondida</strong>.
            </small>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
            <button type="submit" class="btn btn-primary">
              <i class="fa-solid fa-paper-plane me-1"></i> Enviar respuesta
            </button>
          </div>
        </form>

      </div>
    </div>
  </div>

  <!-- 🔗 Conexión a Firebase para preguntas no respondidas -->
  <script type="module">
    import { database, ref, onValue, push, update } from "../config/firebase_init.js";

    const preguntasRef = ref(database, 'preguntas_no_respondidas');
    const faqsRef      = ref(database, 'faqs');

    const tbodyPreg   = document.getElementById('tbody-preguntas');
    const formResp    = document.getElementById('formRespuesta');
    const txtPregunta = document.getElementById('rPregunta');
    const txtResp     = document.getElementById('rRespuesta');
    const txtCat      = document.getElementById('rCategoria');
    const hiddenId    = document.getElementById('rIdPregunta');

    // 1) Listar preguntas no respondidas
    onValue(preguntasRef, (snapshot) => {
      const data = snapshot.val() || {};
      tbodyPreg.innerHTML = '';

      let index = 1;
      Object.entries(data).forEach(([id, item]) => {
        const tr = document.createElement('tr');

        const tdIndex = document.createElement('td');
        tdIndex.textContent = index++;

        const tdPregunta = document.createElement('td');
        tdPregunta.textContent = item.pregunta || '';

        const tdFecha = document.createElement('td');
        if (item.fecha) {
          const d = new Date(item.fecha);
          tdFecha.textContent = d.toLocaleString();
        } else {
          tdFecha.innerHTML = '<span class="text-muted small">—</span>';
        }

        const tdEstado = document.createElement('td');
        const spanEstado = document.createElement('span');
        spanEstado.classList.add('pill-status');
        if (item.estado === 'respondida') {
          spanEstado.classList.add('done');
          spanEstado.textContent = 'Respondida';
        } else {
          spanEstado.classList.add('pending');
          spanEstado.textContent = 'Pendiente';
        }
        tdEstado.appendChild(spanEstado);

        const tdAcc = document.createElement('td');
        tdAcc.className = 'text-center';

        const btnResp = document.createElement('button');
        btnResp.type = 'button';
        btnResp.className = 'btn-outline';
        btnResp.innerHTML = '<i class="fa-solid fa-reply me-1"></i> Responder';

        btnResp.onclick = () => {
          txtPregunta.value = item.pregunta || '';
          txtResp.value     = item.respuesta_sugerida || '';
          txtCat.value      = item.categoria || '';
          hiddenId.value    = id;

          const modalEl = document.getElementById('modalResponder');
          const modal   = new bootstrap.Modal(modalEl);
          modal.show();
        };

        tdAcc.appendChild(btnResp);

        tr.appendChild(tdIndex);
        tr.appendChild(tdPregunta);
        tr.appendChild(tdFecha);
        tr.appendChild(tdEstado);
        tr.appendChild(tdAcc);

        tbodyPreg.appendChild(tr);
      });
    });

    // 2) Guardar respuesta: crear FAQ + marcar pregunta respondida
    formResp.addEventListener('submit', async (e) => {
      e.preventDefault();

      const idPregunta = hiddenId.value;
      const pregunta   = txtPregunta.value.trim();
      const respuesta  = txtResp.value.trim();
      const categoria  = txtCat.value.trim();

      if (!idPregunta || !pregunta || !respuesta) {
        Swal.fire({
          icon: 'warning',
          title: 'Faltan datos',
          text: 'Revisa que la pregunta y la respuesta estén completas.',
          confirmButtonColor: '#1d4ed8'
        });
        return;
      }

      try {
        // 2.1. Crear FAQ
        const nuevaFaqRef = await push(faqsRef, {
          pregunta,
          respuesta,
          categoria: categoria || null,
          fecha_creacion: new Date().toISOString(),
          origen: 'preguntas_no_respondidas'
        });

        // 2.2. Actualizar pregunta no respondida
        const pregRef = ref(database, 'preguntas_no_respondidas/' + idPregunta);
        await update(pregRef, {
          estado: 'respondida',
          faq_id: nuevaFaqRef.key,
          respuesta: respuesta,
          categoria: categoria || null
        });

        Swal.fire({
          icon: 'success',
          title: 'Respuesta enviada',
          text: 'La respuesta se guardó como FAQ y la pregunta quedó marcada como respondida.',
          timer: 2000,
          showConfirmButton: false
        });

        formResp.reset();
        const modalEl = document.getElementById('modalResponder');
        const modal   = bootstrap.Modal.getInstance(modalEl);
        if (modal) modal.hide();

      } catch (err) {
        console.error(err);
        Swal.fire({
          icon: 'error',
          title: 'Error al guardar',
          text: 'No se pudo guardar la respuesta. Intenta nuevamente.',
          confirmButtonColor: '#1d4ed8'
        });
      }
    });
  </script>
</body>
</html>
