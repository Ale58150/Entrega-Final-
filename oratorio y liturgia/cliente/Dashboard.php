<!DOCTYPE html>
<html lang="es">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Panel de Administración - Todo Incluido</title>

  <!-- Bootstrap, FontAwesome, ChartJS, Export libs -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

  <style>
    :root {
      --primary: #0d6efd;
      --sidebar-bg: #343a40;
      --sidebar-hover: #495057;
      --sidebar-active: #0d6efd;
      --card-bg: #ffffff;
      --muted: #6c757d;
    }

    /* DARK THEME VARS (applied when body.dark) */
    body.dark {
      --primary: #4e73df;
      --sidebar-bg: #1f2428;
      --sidebar-hover: #2b3136;
      --card-bg: #111315;
      --muted: #aeb6bd;
      background: #0b0d0f;
      color: #e6eef6;
    }

    html,
    body {
      height: 100%;
      margin: 0;
      font-family: Segoe UI, Tahoma, Geneva, Verdana, sans-serif;
      background: var(--card-bg);
    }

    /* SIDEBAR */
    #sidebar {
      position: fixed;
      left: 0;
      top: 0;
      bottom: 0;
      width: 250px;
      background: var(--sidebar-bg);
      color: #fff;
      z-index: 1100;
      transition: transform .28s ease, box-shadow .28s;
      box-shadow: 0 0 12px rgba(0, 0, 0, .12);
    }

    #sidebar.hidden {
      transform: translateX(-260px)
    }

    #sidebar .sidebar-header {
      padding: 16px;
      border-bottom: 1px solid rgba(255, 255, 255, .06);
      display: flex;
      align-items: center;
      justify-content: space-between
    }

    #sidebar .sidebar-header h3 {
      margin: 0;
      font-size: 1rem
    }

    #sidebar .close-sidebar {
      background: transparent;
      border: 0;
      color: inherit
    }

    #sidebar .components {
      padding: 12px 0;
      overflow: auto;
      height: calc(100vh - 220px)
    }

    #sidebar .components li a {
      display: block;
      padding: 10px 18px;
      color: rgba(255, 255, 255, .9);
      text-decoration: none;
      border-left: 3px solid transparent;
      transition: all .18s ease
    }

    #sidebar .components li a i {
      width: 20px;
      margin-right: 10px;
      text-align: center
    }

    #sidebar .components li a:hover {
      background: var(--sidebar-hover);
      color: #fff;
      border-left: 3px solid var(--sidebar-active)
    }

    #sidebar .components li.active>a {
      background: var(--sidebar-active);
      color: #fff;
      border-left: 3px solid #fff
    }

    /* Submenu improved */
    .has-submenu>.submenu-toggle {
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 10px 18px;
      color: rgba(255, 255, 255, .9)
    }

    .submenu {
      max-height: 0;
      overflow: hidden;
      transition: max-height .28s ease;
      padding-left: 0;
      background: rgba(255, 255, 255, .02)
    }

    .submenu.show {
      max-height: 240px;
      padding-top: 6px;
      padding-bottom: 6px
    }

    .submenu li a {
      padding: 10px 45px;
      display: block;
      color: rgba(255, 255, 255, .92)
    }

    .rotate-icon {
      transition: transform .28s ease
    }

    .has-submenu.open .rotate-icon {
      transform: rotate(90deg)
    }

    /* overlay */
    #overlaySidebar {
      position: fixed;
      inset: 0;
      background: rgba(0, 0, 0, .45);
      z-index: 1050;
      opacity: 0;
      visibility: hidden;
      transition: opacity .18s ease, visibility .18s
    }

    #overlaySidebar.show {
      opacity: 1;
      visibility: visible
    }

    /* main content */
    #content {
      margin-left: 250px;
      padding: 18px;
      transition: margin-left .28s ease;
      min-height: 100vh;
      background: linear-gradient(180deg, rgba(255, 255, 255, 0.02), transparent)
    }

    #content.fullwidth {
      margin-left: 0
    }

    .navbar {
      margin-bottom: 18px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, .06);
      background: var(--card-bg)
    }

    .card {
      border-radius: 10px;
      background: var(--card-bg);
      box-shadow: 0 6px 16px rgba(0, 0, 0, 0.04)
    }

    .stats-card {
      padding: 16px;
      color: #fff;
      text-align: center;
      border-radius: 10px
    }

    .stats-number {
      font-size: 2rem;
      font-weight: 700
    }

    .bg-custom-primary {
      background: linear-gradient(45deg, #4e73df, #224abe)
    }

    .bg-custom-success {
      background: linear-gradient(45deg, #1cc88a, #13855c)
    }

    .bg-custom-info {
      background: linear-gradient(45deg, #36b9cc, #258391)
    }

    /* responsive toggles - MEJORADO */
    #sidebarToggle {
      background: transparent;
      border: 0;
      color: var(--sidebar-bg);
      font-size: 1.15rem
    }

    @media (max-width:992px) {
      #sidebar {
        transform: translateX(-260px)
      }

      #sidebar.visible {
        transform: translateX(0)
      }

      #content {
        margin-left: 0
      }

      #overlaySidebar {
        display: block
      }
    }

    .table th {
      background-color: #4e73df;
      color: #fff
    }

    .section-title {
      border-left: 4px solid var(--primary);
      padding-left: 10px;
      margin: 14px 0
    }

    .small-muted {
      color: var(--muted);
      font-size: .9rem
    }

    /* search boxes */
    .search-input {
      max-width: 360px
    }

    /* toast container */
    #toasts {
      position: fixed;
      right: 18px;
      top: 18px;
      z-index: 2000;
    }

    /* subtle focus */
    a:focus,
    button:focus,
    input:focus {
      outline: 3px solid rgba(78, 115, 223, 0.12);
      outline-offset: 2px;
    }

    /* Export dropdown improvements */
    .export-dropdown .dropdown-menu {
      width: 200px;
    }

    .export-dropdown .dropdown-item {
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .export-dropdown .dropdown-item i {
      width: 16px;
      text-align: center;
    }

    /* Mejoras adicionales */
    .sidebar-toggle-desktop {
      background: transparent;
      border: 0;
      color: var(--sidebar-bg);
      font-size: 1.15rem;
      transition: transform 0.3s ease;
    }

    .sidebar-toggle-desktop.rotated {
      transform: rotate(90deg);
    }

    .btn-action {
      transition: all 0.2s ease;
    }

    .btn-action:hover {
      transform: scale(1.05);
    }

    .stats-card {
      transition: transform 0.3s ease;
    }

    .stats-card:hover {
      transform: translateY(-5px);
    }

    .nav-tabs .nav-link {
      border: none;
      color: var(--muted);
      font-weight: 500;
    }

    .nav-tabs .nav-link.active {
      border-bottom: 3px solid var(--primary);
      color: var(--primary);
      background: transparent;
    }

    /* Botones de exportación mejorados */
    .export-buttons {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
    }

    .export-buttons .btn {
      display: flex;
      align-items: center;
      justify-content: center;
      min-width: 100px;
      transition: all 0.3s ease;
      border-radius: 6px;
      font-weight: 500;
    }

    .export-buttons .btn i {
      margin-right: 6px;
    }

    .export-all-btn {
      background: linear-gradient(45deg, #6c757d, #495057);
      border: none;
      color: white;
    }

    .export-all-btn:hover {
      background: linear-gradient(45deg, #5a6268, #3d4449);
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }
  </style>
</head>

<body>

  <!-- Overlay (mobile) -->
  <div id="overlaySidebar" tabindex="-1" aria-hidden="true"></div>

  <!-- SIDEBAR -->
  <nav id="sidebar" aria-label="Sidebar">
    <div class="sidebar-header">
      <h3><i class="fas fa-calendar-alt me-2"></i>Panel Eventos</h3>
      <div>
        <button id="themeToggle" class="btn btn-sm btn-outline-light me-2" title="Cambiar tema"><i class="fas fa-sun"></i></button>
        <button class="close-sidebar d-lg-none" id="closeSidebar" aria-label="Cerrar menú"><i class="fas fa-times"></i></button>
      </div>
    </div>

    <ul class="list-unstyled components">
      <li class="active"><a href="#"><i class="fas fa-tachometer-alt"></i> Dashboard</a></li>
      <li><a href="../cliente/PaginaInicio.php"><i class="fas fa-home"></i> Inicio</a></li>
      <li><a href="../cliente/Panel_actividades.php"><i class="fas fa-tachometer-alt"></i> Panel de Actividades</a></li>
      <li><a href="../cliente/Calendario.php"><i class="fas fa-calendar-alt"></i> Calendario</a></li>


      <!-- Improved submenu -->
      <li class="has-submenu">
        <div class="submenu-toggle" aria-expanded="false">
          <span><i class="fas fa-file-alt me-2"></i> Formularios</span>
          <i class="fas fa-chevron-right rotate-icon"></i>
        </div>
        <ul class="submenu list-unstyled">
          <li><a href="../cliente/actividades.php"><i class="fas fa-hands-helping me-2"></i> Actividades</a></li>
          <li><a href="#"><i class="fas fa-user-check me-2"></i> Asistencias</a></li>
          <li><a href="../cliente/eventos.php"><i class="fas fa-calendar-alt me-2"></i> Eventos</a></li>

          <li><a href="#"><i class="fas fa-cog me-2"></i> Configuración</a></li>
        </ul>
      </li>

      <li><a href="#"><i class="fas fa-calendar-check"></i> Mis Eventos</a></li>
      <li><a href="#"><i class="fas fa-users"></i> Participantes</a></li>
      <li><a href="#"><i class="fas fa-chart-bar"></i> Reportes</a></li>
      <li><a href="#"><i class="fas fa-question-circle"></i> Ayuda</a></li>
    </ul>

    <div class="p-3 text-white mt-auto">
      <div class="d-flex align-items-center">
        <img src="https://ui-avatars.com/api/?name=Admin+User&background=0D8ABC&color=fff" class="rounded-circle" width="40" height="40" alt="Usuario">
        <div class="ms-3">
          <h6 class="mb-0">Administrador</h6>
          <small class="small-muted">alajandro@gmail.com</small>
        </div>
      </div>
    </div>
  </nav>

  <!-- MAIN CONTENT -->
  <div id="content">
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
      <div class="container-fluid d-flex align-items-center">
        <button id="sidebarToggle" class="me-3 btn sidebar-toggle-desktop" aria-label="Abrir menú"><i class="fas fa-bars"></i></button>
        <a class="navbar-brand" href="#"><i class="fas fa-calendar-alt me-2"></i>Panel de Eventos</a>

        <div class="ms-auto d-flex align-items-center gap-2">
          <input id="searchGlobal" class="form-control form-control-sm search-input" placeholder="Buscar eventos/usuarios..." title="Buscar en tablas">
          <div class="dropdown export-dropdown">
            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Exportar</button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="#" id="expExcel"><i class="fas fa-file-excel"></i> Exportar Excel</a></li>
              <li><a class="dropdown-item" href="#" id="expPdf"><i class="fas fa-file-pdf"></i> Exportar PDF</a></li>
              <li>
                <hr class="dropdown-divider">
              </li>
              <li><a class="dropdown-item" href="#" id="expAll"><i class="fas fa-file-archive"></i> Exportar Todo</a></li>
            </ul>
          </div>
          <div class="vr d-none d-md-block"></div>
          <div class="dropdown">
            <a class="nav-link dropdown-toggle p-0" href="#" data-bs-toggle="dropdown"><i class="fas fa-user-circle fa-2x"></i></a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i> Perfil</a></li>
              <li><a class="dropdown-item" href="../cliente/IniciarSesion.php"><i class="fas fa-sign-out-alt me-2"></i> Cerrar Sesión</a></li>
            </ul>
          </div>
        </div>
      </div>
    </nav>

    <div class="container-fluid py-3">
      <div class="row align-items-center mb-2">
        <div class="col-md-6">
          <h2 class="section-title">Resumen Estadístico</h2>
        </div>
      </div>

      <!-- STATS -->
      <div class="row mb-4">
        <div class="col-md-4 mb-3">
          <div class="card stats-card bg-custom-primary">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="mb-0">Próximos Eventos</h6>
                <div id="proximos-eventos" class="stats-number">0</div>
              </div>
              <i class="fas fa-calendar-check fa-2x opacity-75"></i>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-3">
          <div class="card stats-card bg-custom-success">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="mb-0">Usuarios Inscritos</h6>
                <div id="usuarios-inscritos" class="stats-number">0</div>
              </div>
              <i class="fas fa-users fa-2x opacity-75"></i>
            </div>
          </div>
        </div>
        <div class="col-md-4 mb-3">
          <div class="card stats-card bg-custom-info">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <h6 class="mb-0">Participación Promedio</h6>
                <div id="participacion" class="stats-number">0%</div>
              </div>
              <i class="fas fa-chart-bar fa-2x opacity-75"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- CHART -->
      <div class="row mb-4">
        <div class="col-12">
          <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
              <h5 class="m-0">Participación en Eventos</h5>
              <div class="small-muted">Últimos eventos</div>
            </div>
            <div class="card-body">
              <div class="chart-container" style="height:360px"><canvas id="grafico-participacion"></canvas></div>
            </div>
          </div>
        </div>
      </div>

      <!-- ACTIONS -->
      <div class="row mb-3">
        <div class="col-12 d-flex flex-wrap justify-content-between gap-2">
          <div>
            <button class="btn btn-primary" onclick="mostrarFormularioAgregar()"><i class="fas fa-plus me-1"></i> Agregar Evento</button>
            <button class="btn btn-success" onclick="mostrarFormularioInscripcion()"><i class="fas fa-user-plus me-1"></i> Nueva Inscripción</button>
          </div>
          <div>
            <input id="filterEventos" class="form-control form-control-sm d-inline-block search-input" placeholder="Filtrar eventos..." style="width:260px">
          </div>
        </div>
      </div>

      <!-- TABS: Eventos / Inscripciones -->
      <ul class="nav nav-tabs mb-3" id="myTab" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#eventos">Eventos</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#inscripciones">Inscripciones</button></li>
      </ul>

      <div class="tab-content">
        <!-- EVENTOS -->
        <div class="tab-pane fade show active" id="eventos">
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h5 class="m-0">Lista de Eventos</h5>
              <div class="export-section">
                <div class="export-buttons">
                  <button class="btn btn-outline-success btn-sm" onclick="exportEventos('excel')"><i class="fas fa-file-excel me-1"></i>Excel</button>
                  <button class="btn btn-outline-danger btn-sm" onclick="exportEventos('pdf')"><i class="fas fa-file-pdf me-1"></i>PDF</button>
                </div>
              </div>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-hover" id="table-eventos">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Nombre</th>
                      <th>Fecha</th>
                      <th>Lugar</th>
                      <th>Participación</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody id="tabla-eventos">
                    <tr>
                      <td colspan="6" class="text-center">No hay eventos registrados</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>

        <!-- INSCRIPCIONES -->
        <div class="tab-pane fade" id="inscripciones">
          <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
              <h5 class="m-0">Lista de Inscripciones</h5>
              <div class="export-section">
                <div class="export-buttons">
                  <button class="btn btn-outline-success btn-sm" onclick="exportInscripciones('excel')"><i class="fas fa-file-excel me-1"></i>Excel</button>
                  <button class="btn btn-outline-danger btn-sm" onclick="exportInscripciones('pdf')"><i class="fas fa-file-pdf me-1"></i>PDF</button>
                </div>
              </div>
            </div>
            <div class="card-body">
              <div class="table-responsive">
                <table class="table table-hover" id="table-inscripciones">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Evento</th>
                      <th>Usuario</th>
                      <th>Fecha</th>
                      <th>Acciones</th>
                    </tr>
                  </thead>
                  <tbody id="tabla-inscripciones">
                    <tr>
                      <td colspan="5" class="text-center">No hay inscripciones registradas</td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div> <!-- container -->
  </div> <!-- content -->

  <!-- MODALES -->
  <div class="modal fade" id="eventoModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title" id="modalTitle">Agregar Evento</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body">
          <form id="formEvento" class="needs-validation" novalidate>
            <input type="hidden" id="eventoId">
            <div class="mb-3"><label class="form-label">Nombre</label><input type="text" id="nombre" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Fecha</label><input type="date" id="fecha" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Lugar</label><input type="text" id="lugar" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Participación (%)</label><input type="number" id="participacionInput" class="form-control" min="0" max="100" value="0" required></div>
          </form>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button class="btn btn-primary" id="saveEventoBtn">Guardar</button>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="inscripcionModal" tabindex="-1">
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header bg-primary text-white">
          <h5 class="modal-title">Nueva Inscripción</h5>
          <button class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <form id="formInscripcion" class="needs-validation" novalidate>
            <div class="mb-3">
              <label class="form-label">Evento</label>
              <select id="id_evento" class="form-select" required>
                <option value="" disabled selected>Seleccionar evento...</option>
              </select>
            </div>
            <div class="mb-3"><label class="form-label">Nombre de Usuario</label><input id="nombre_usuario" class="form-control" required></div>
          </form>
        </div>
        <div class="modal-footer">
          <button class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
          <button class="btn btn-primary" id="saveInscripcionBtn">Guardar</button>
        </div>
      </div>
    </div>
  </div>

  <!-- Toast container -->
  <div id="toasts" class="position-fixed top-0 end-0 p-3"></div>

  <!-- Bootstrap bundle -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    /****************************
     *  Variables & references
     ****************************/
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlaySidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const closeSidebarBtn = document.getElementById('closeSidebar');
    const themeToggle = document.getElementById('themeToggle');
    const toastContainer = document.getElementById('toasts');

    const modalEvento = new bootstrap.Modal(document.getElementById('eventoModal'));
    const modalInscripcion = new bootstrap.Modal(document.getElementById('inscripcionModal'));
    const saveEventoBtn = document.getElementById('saveEventoBtn');
    const saveInscripcionBtn = document.getElementById('saveInscripcionBtn');

    let eventosData = JSON.parse(localStorage.getItem('eventosData')) || [];
    let inscripcionesData = JSON.parse(localStorage.getItem('inscripcionesData')) || [];
    let chart = null;

    // Estado inicial del sidebar - visible por defecto en desktop
    let sidebarState = localStorage.getItem('sidebarState') || 'open';

    /****************************
     * Utility: Toasts
     ****************************/
    function showToast(message, type = 'success', timeout = 3000) {
      const id = 't' + Date.now();
      const klass = type === 'error' ? 'bg-danger text-white' : 'bg-dark text-white';
      const el = document.createElement('div');
      el.className = `toast ${klass}`;
      el.role = 'alert';
      el.ariaLive = 'polite';
      el.ariaAtomic = 'true';
      el.innerHTML = `<div class="d-flex"><div class="toast-body">${message}</div><button type="button" class="btn-close btn-close-white ms-auto me-2" data-bs-dismiss="toast" aria-label="Close"></button></div>`;
      toastContainer.appendChild(el);
      const bs = new bootstrap.Toast(el, {
        delay: timeout
      });
      bs.show();
      el.addEventListener('hidden.bs.toast', () => el.remove());
    }

    /****************************
     * Sidebar open/close behavior - CORREGIDO
     ****************************/
    function toggleSidebar() {
      if (window.innerWidth < 992) {
        // Comportamiento móvil
        sidebar.classList.toggle('visible');
        overlay.classList.toggle('show');
      } else {
        // Comportamiento desktop
        sidebar.classList.toggle('hidden');
        document.getElementById('content').classList.toggle('fullwidth');
        sidebarToggle.classList.toggle('rotated');

        // Guardar estado
        sidebarState = sidebar.classList.contains('hidden') ? 'closed' : 'open';
        localStorage.setItem('sidebarState', sidebarState);
      }
    }

    function closeSidebarMobile() {
      sidebar.classList.remove('visible');
      overlay.classList.remove('show');
    }

    sidebarToggle.addEventListener('click', toggleSidebar);
    closeSidebarBtn.addEventListener('click', closeSidebarMobile);
    overlay.addEventListener('click', closeSidebarMobile);

    /****************************
     * Theme: dark / light toggle
     ****************************/
    // Restore theme
    const savedTheme = localStorage.getItem('panelTheme') || 'light';
    if (savedTheme === 'dark') document.body.classList.add('dark');
    updateThemeIcon();

    themeToggle.addEventListener('click', () => {
      document.body.classList.toggle('dark');
      localStorage.setItem('panelTheme', document.body.classList.contains('dark') ? 'dark' : 'light');
      updateThemeIcon();
      showToast('Tema cambiado', 'success', 1500);
    });

    function updateThemeIcon() {
      themeToggle.innerHTML = document.body.classList.contains('dark') ? '<i class="fas fa-moon"></i>' : '<i class="fas fa-sun"></i>';
    }

    /****************************
     * Submenu improved
     ****************************/
    document.querySelectorAll('.has-submenu').forEach(li => {
      const toggle = li.querySelector('.submenu-toggle');
      const submenu = li.querySelector('.submenu');
      toggle.addEventListener('click', (e) => {
        e.preventDefault();
        const isOpen = submenu.classList.contains('show');
        // close others
        document.querySelectorAll('.submenu.show').forEach(s => {
          if (s !== submenu) {
            s.classList.remove('show');
            s.parentElement.classList.remove('open');
          }
        });
        submenu.classList.toggle('show', !isOpen);
        li.classList.toggle('open', !isOpen);
      });
    });

    /****************************
     * LocalStorage helpers
     ****************************/
    function guardarEnLocalStorage() {
      localStorage.setItem('eventosData', JSON.stringify(eventosData));
      localStorage.setItem('inscripcionesData', JSON.stringify(inscripcionesData));
    }

    /****************************
     * Stats animation helper
     ****************************/
    function animateValue(el, start, end, duration = 700) {
      const range = end - start;
      let startTime = null;

      function step(ts) {
        if (!startTime) startTime = ts;
        const progress = Math.min((ts - startTime) / duration, 1);
        el.textContent = Math.round(start + range * progress);
        if (progress < 1) requestAnimationFrame(step);
      }
      requestAnimationFrame(step);
    }

    /****************************
     * Load / render functions
     ****************************/
    function cargarResumen() {
      const pe = document.getElementById('proximos-eventos');
      const ui = document.getElementById('usuarios-inscritos');
      const part = document.getElementById('participacion');

      const totalEventos = eventosData.length;
      const totalIns = inscripcionesData.length;
      const promedio = totalEventos > 0 ? (eventosData.reduce((a, e) => a + Number(e.participacion || 0), 0) / totalEventos).toFixed(1) : 0;

      animateValue(pe, Number(pe.textContent.replace('%', '')) || 0, totalEventos, 600);
      animateValue(ui, Number(ui.textContent.replace('%', '')) || 0, totalIns, 600);
      // participación percent animate: show with % (float)
      let startVal = parseFloat(part.textContent) || 0;
      let endVal = parseFloat(promedio);
      const dur = 700;
      let startTime = null;

      function step(ts) {
        if (!startTime) startTime = ts;
        const p = Math.min((ts - startTime) / dur, 1);
        part.textContent = (startVal + (endVal - startVal) * p).toFixed(1) + '%';
        if (p < 1) requestAnimationFrame(step);
      }
      requestAnimationFrame(step);
    }

    function cargarSelectEventos() {
      const select = document.getElementById('id_evento');
      if (!select) return;
      select.innerHTML = `<option value="" disabled selected>Seleccionar evento...</option>`;
      eventosData.forEach(ev => {
        const opt = document.createElement('option');
        opt.value = ev.id;
        opt.textContent = ev.nombre;
        select.appendChild(opt);
      });
    }

    function actualizarGrafico(labels, data) {
      const ctx = document.getElementById('grafico-participacion').getContext('2d');
      if (chart) chart.destroy();
      chart = new Chart(ctx, {
        type: 'bar',
        data: {
          labels,
          datasets: [{
            label: 'Participación (%)',
            data,
            backgroundColor: 'rgba(78,115,223,0.8)',
            borderColor: 'rgba(78,115,223,1)',
            borderWidth: 1
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          scales: {
            y: {
              beginAtZero: true,
              max: 100,
              title: {
                display: true,
                text: 'Porcentaje'
              }
            }
          },
          plugins: {
            legend: {
              display: false
            }
          }
        }
      });
    }

    function cargarEventos() {
      const tabla = document.getElementById('tabla-eventos');
      tabla.innerHTML = '';
      const nombres = [];
      const participaciones = [];
      if (eventosData.length === 0) {
        tabla.innerHTML = `<tr><td colspan="6" class="text-center">No hay eventos registrados</td></tr>`;
      } else {
        eventosData.forEach(ev => {
          nombres.push(ev.nombre);
          participaciones.push(ev.participacion || 0);
          const tr = document.createElement('tr');
          tr.innerHTML = `
          <td>${ev.id}</td>
          <td>${ev.nombre}</td>
          <td>${ev.fecha}</td>
          <td>${ev.lugar}</td>
          <td>
            <div class="d-flex align-items-center">
              <input type="number" min="0" max="100" value="${ev.participacion||0}" class="form-control form-control-sm w-auto me-2" onchange="actualizarParticipacion(${ev.id}, this.value)">
              <span class="small">%</span>
            </div>
          </td>
          <td>
            <button class="btn btn-sm btn-primary btn-action" onclick="editarEvento(${ev.id})"><i class="fas fa-edit"></i></button>
            <button class="btn btn-sm btn-danger btn-action" onclick="eliminarEvento(${ev.id})"><i class="fas fa-trash"></i></button>
          </td>`;
          tabla.appendChild(tr);
        });
      }
      actualizarGrafico(nombres, participaciones);
      cargarSelectEventos();
    }

    function cargarInscripciones() {
      const tabla = document.getElementById('tabla-inscripciones');
      tabla.innerHTML = '';
      if (inscripcionesData.length === 0) tabla.innerHTML = `<tr><td colspan="5" class="text-center">No hay inscripciones registradas</td></tr>`;
      else inscripcionesData.forEach(ins => {
        const tr = document.createElement('tr');
        tr.innerHTML = `<td>${ins.id}</td><td>${ins.evento_nombre}</td><td>${ins.nombre_usuario}</td><td>${ins.fecha_inscripcion}</td>
        <td><button class="btn btn-sm btn-danger btn-action" onclick="eliminarInscripcion(${ins.id})"><i class="fas fa-trash"></i></button></td>`;
        tabla.appendChild(tr);
      });
    }

    /****************************
     * CRUD Eventos & Inscripciones
     ****************************/
    function mostrarFormularioAgregar() {
      document.getElementById('formEvento').reset();
      document.getElementById('eventoId').value = '';
      document.getElementById('modalTitle').textContent = 'Agregar Evento';
      modalEvento.show();
    }

    function editarEvento(id) {
      const ev = eventosData.find(e => e.id == id);
      if (!ev) return;
      document.getElementById('eventoId').value = ev.id;
      document.getElementById('nombre').value = ev.nombre;
      document.getElementById('fecha').value = ev.fecha;
      document.getElementById('lugar').value = ev.lugar;
      document.getElementById('participacionInput').value = ev.participacion || 0;
      document.getElementById('modalTitle').textContent = 'Editar Evento';
      modalEvento.show();
    }

    function eliminarEvento(id) {
      if (!confirm('¿Seguro quieres eliminar este evento?')) return;
      const idx = eventosData.findIndex(e => e.id === id);
      if (idx !== -1) eventosData.splice(idx, 1);
      guardarEnLocalStorage();
      cargarEventos();
      cargarResumen();
      showToast('Evento eliminado', 'success');
    }

    function actualizarParticipacion(id, nuevoValor) {
      const idx = eventosData.findIndex(e => e.id == id);
      if (idx !== -1) {
        eventosData[idx].participacion = parseInt(nuevoValor) || 0;
        guardarEnLocalStorage();
        cargarResumen();
        cargarEventos();
      }
    }

    saveEventoBtn.addEventListener('click', () => {
      const form = document.getElementById('formEvento');
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }
      const id = document.getElementById('eventoId').value;
      const nombre = document.getElementById('nombre').value.trim();
      const fecha = document.getElementById('fecha').value;
      const lugar = document.getElementById('lugar').value.trim();
      const participacion = parseInt(document.getElementById('participacionInput').value) || 0;

      if (id) {
        const i = eventosData.findIndex(e => e.id == id);
        if (i !== -1) eventosData[i] = {
          id: Number(id),
          nombre,
          fecha,
          lugar,
          participacion
        };
        showToast('Evento actualizado', 'success');
      } else {
        const newId = eventosData.length > 0 ? Math.max(...eventosData.map(e => e.id)) + 1 : 1;
        eventosData.push({
          id: newId,
          nombre,
          fecha,
          lugar,
          participacion
        });
        showToast('Evento creado', 'success');
      }
      guardarEnLocalStorage();
      modalEvento.hide();
      cargarEventos();
      cargarResumen();
    });

    function mostrarFormularioInscripcion() {
      document.getElementById('formInscripcion').reset();
      cargarSelectEventos();
      modalInscripcion.show();
    }

    saveInscripcionBtn.addEventListener('click', () => {
      const form = document.getElementById('formInscripcion');
      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }
      const id_evento = document.getElementById('id_evento').value;
      const ev = eventosData.find(e => e.id == id_evento);
      if (!ev) {
        alert('Evento no válido');
        return;
      }
      const nombre_usuario = document.getElementById('nombre_usuario').value.trim();
      const newId = inscripcionesData.length > 0 ? Math.max(...inscripcionesData.map(i => i.id)) + 1 : 1;
      const fecha_inscripcion = new Date().toISOString().split('T')[0];
      inscripcionesData.push({
        id: newId,
        id_evento,
        evento_nombre: ev.nombre,
        nombre_usuario,
        fecha_inscripcion
      });
      guardarEnLocalStorage();
      modalInscripcion.hide();
      cargarInscripciones();
      cargarResumen();
      showToast('Inscripción creada', 'success');
    });

    function eliminarInscripcion(id) {
      if (!confirm('¿Seguro quieres eliminar esta inscripción?')) return;
      const idx = inscripcionesData.findIndex(i => i.id === id);
      if (idx !== -1) inscripcionesData.splice(idx, 1);
      guardarEnLocalStorage();
      cargarInscripciones();
      cargarResumen();
      showToast('Inscripción eliminada', 'success');
    }

    /****************************
     * Export helpers: Excel / PDF - MEJORADO
     ****************************/
    function exportEventos(format) {
      if (format === 'excel') {
        exportToExcel(eventosData, 'Eventos', 'Eventos.xlsx');
      } else if (format === 'pdf') {
        exportToPDF(eventosData, 'Eventos', 'Eventos.pdf');
      }
    }

    function exportInscripciones(format) {
      if (format === 'excel') {
        exportToExcel(inscripcionesData, 'Inscripciones', 'Inscripciones.xlsx');
      } else if (format === 'pdf') {
        exportToPDF(inscripcionesData, 'Inscripciones', 'Inscripciones.pdf');
      }
    }

    function exportAll() {
      showToast('Exportando todos los datos...', 'success', 2000);

      // Crear un archivo Excel con ambas hojas
      const wb = XLSX.utils.book_new();

      if (eventosData.length > 0) {
        const wsEventos = createFormattedWorksheet(eventosData, 'Eventos');
        XLSX.utils.book_append_sheet(wb, wsEventos, 'Eventos');
      }

      if (inscripcionesData.length > 0) {
        const wsInscripciones = createFormattedWorksheet(inscripcionesData, 'Inscripciones');
        XLSX.utils.book_append_sheet(wb, wsInscripciones, 'Inscripciones');
      }

      XLSX.writeFile(wb, 'Datos_Completos.xlsx');
      showToast('Archivo Excel con todos los datos descargado', 'success');
    }

    function createFormattedWorksheet(data, title) {
      // Crear hoja de trabajo básica
      const ws = XLSX.utils.json_to_sheet(data);

      // Obtener el rango de la hoja
      const range = XLSX.utils.decode_range(ws['!ref']);

      // Aplicar formato a las celdas
      for (let R = range.s.r; R <= range.e.r; R++) {
        for (let C = range.s.c; C <= range.e.c; C++) {
          const cell_address = {
            c: C,
            r: R
          };
          const cell_ref = XLSX.utils.encode_cell(cell_address);

          if (!ws[cell_ref]) continue;

          // Formato para la primera fila (encabezados)
          if (R === 0) {
            ws[cell_ref].s = {
              fill: {
                fgColor: {
                  rgb: "4E73DF"
                }
              },
              font: {
                bold: true,
                color: {
                  rgb: "FFFFFF"
                }
              },
              alignment: {
                horizontal: "center",
                vertical: "center"
              },
              border: {
                top: {
                  style: "thin",
                  color: {
                    rgb: "000000"
                  }
                },
                left: {
                  style: "thin",
                  color: {
                    rgb: "000000"
                  }
                },
                bottom: {
                  style: "thin",
                  color: {
                    rgb: "000000"
                  }
                },
                right: {
                  style: "thin",
                  color: {
                    rgb: "000000"
                  }
                }
              }
            };
          } else {
            // Formato para las filas de datos
            ws[cell_ref].s = {
              font: {
                color: {
                  rgb: "2E2E2E"
                }
              },
              alignment: {
                vertical: "center"
              },
              border: {
                top: {
                  style: "thin",
                  color: {
                    rgb: "D0D0D0"
                  }
                },
                left: {
                  style: "thin",
                  color: {
                    rgb: "D0D0D0"
                  }
                },
                bottom: {
                  style: "thin",
                  color: {
                    rgb: "D0D0D0"
                  }
                },
                right: {
                  style: "thin",
                  color: {
                    rgb: "D0D0D0"
                  }
                }
              }
            };

            // Alternar colores de fila para mejor legibilidad
            if (R % 2 === 0) {
              ws[cell_ref].s.fill = {
                fgColor: {
                  rgb: "F8F9FA"
                }
              };
            } else {
              ws[cell_ref].s.fill = {
                fgColor: {
                  rgb: "FFFFFF"
                }
              };
            }
          }
        }
      }

      // Ajustar el ancho de las columnas automáticamente
      const colWidths = [];
      const headers = Object.keys(data[0]);

      headers.forEach(header => {
        let maxLength = header.length;
        data.forEach(row => {
          const cellValue = row[header] ? String(row[header]) : '';
          if (cellValue.length > maxLength) {
            maxLength = cellValue.length;
          }
        });
        // Añadir un poco de espacio extra
        colWidths.push({
          wch: Math.min(maxLength + 2, 50)
        });
      });

      ws['!cols'] = colWidths;

      // Congelar la primera fila (encabezados)
      ws['!freeze'] = {
        x: 0,
        y: 1
      };

      return ws;
    }

    function exportToExcel(data, title, filename = 'export.xlsx') {
      if (!data || data.length === 0) {
        showToast(`No hay datos de ${title} para exportar`, 'error');
        return;
      }

      const wb = XLSX.utils.book_new();
      const ws = createFormattedWorksheet(data, title);
      XLSX.utils.book_append_sheet(wb, ws, title);
      XLSX.writeFile(wb, filename);
      showToast(`${title} Excel descargado`, 'success');
    }

    function exportToPDF(data, title, filename = 'export.pdf') {
      if (!data || data.length === 0) {
        showToast(`No hay datos de ${title} para exportar`, 'error');
        return;
      }

      const {
        jsPDF
      } = window.jspdf;
      const doc = new jsPDF();

      // Título
      doc.setFontSize(16);
      doc.setTextColor(40, 40, 40);
      doc.text(title, 14, 16);

      // Fecha de exportación
      doc.setFontSize(10);
      doc.setTextColor(100, 100, 100);
      const exportDate = new Date().toLocaleDateString('es-ES');
      doc.text(`Exportado el: ${exportDate}`, 14, 24);

      const headers = Object.keys(data[0]);
      const body = data.map(item => headers.map(header => item[header]));

      doc.autoTable({
        startY: 30,
        head: [headers],
        body: body,
        styles: {
          fontSize: 9,
          cellPadding: 3,
          lineColor: [78, 115, 223],
          lineWidth: 0.1
        },
        headStyles: {
          fillColor: [78, 115, 223],
          textColor: 255,
          fontStyle: 'bold'
        },
        alternateRowStyles: {
          fillColor: [245, 245, 245]
        },
        margin: {
          top: 30
        }
      });

      doc.save(filename);
      showToast(`${title} PDF descargado`, 'success');
    }

    // Event listeners para exportación general
    document.getElementById('expExcel').addEventListener('click', (e) => {
      e.preventDefault();
      exportEventos('excel');
    });
    document.getElementById('expPdf').addEventListener('click', (e) => {
      e.preventDefault();
      exportEventos('pdf');
    });
    document.getElementById('expAll').addEventListener('click', (e) => {
      e.preventDefault();
      exportAll();
    });

    /****************************
     * Search & Filter
     ****************************/
    document.getElementById('searchGlobal').addEventListener('input', (e) => {
      const q = e.target.value.toLowerCase().trim();
      filterTables(q);
    });

    document.getElementById('filterEventos').addEventListener('input', (e) => {
      const q = e.target.value.toLowerCase().trim();
      filterEventos(q);
    });

    function filterTables(query) {
      filterEventos(query);
      filterInscripciones(query);
    }

    function filterEventos(query) {
      const tbody = document.getElementById('tabla-eventos');
      if (!tbody) return;
      Array.from(tbody.children).forEach(tr => {
        const text = tr.textContent.toLowerCase();
        tr.style.display = text.includes(query) ? '' : 'none';
      });
    }

    function filterInscripciones(query) {
      const tbody = document.getElementById('tabla-inscripciones');
      if (!tbody) return;
      Array.from(tbody.children).forEach(tr => {
        const text = tr.textContent.toLowerCase();
        tr.style.display = text.includes(query) ? '' : 'none';
      });
    }

    /****************************
     * Initialization & window resize handlers
     ****************************/
    function init() {
      // Aplicar estado del sidebar según el tamaño de pantalla
      if (window.innerWidth >= 992) {
        // Desktop - aplicar estado guardado
        if (sidebarState === 'closed') {
          sidebar.classList.add('hidden');
          document.getElementById('content').classList.add('fullwidth');
          sidebarToggle.classList.add('rotated');
        } else {
          sidebar.classList.remove('hidden');
          document.getElementById('content').classList.remove('fullwidth');
          sidebarToggle.classList.remove('rotated');
        }
      } else {
        // Mobile - sidebar siempre oculto inicialmente
        sidebar.classList.add('hidden');
      }

      cargarResumen();
      cargarEventos();
      cargarInscripciones();
      cargarSelectEventos();
    }

    window.addEventListener('resize', () => {
      if (window.innerWidth >= 992) {
        // Desktop
        overlay.classList.remove('show');
        sidebar.classList.remove('visible');
        // Aplicar estado guardado
        if (sidebarState === 'closed') {
          sidebar.classList.add('hidden');
          document.getElementById('content').classList.add('fullwidth');
          sidebarToggle.classList.add('rotated');
        } else {
          sidebar.classList.remove('hidden');
          document.getElementById('content').classList.remove('fullwidth');
          sidebarToggle.classList.remove('rotated');
        }
      } else {
        // Mobile
        sidebar.classList.add('hidden');
        document.getElementById('content').classList.remove('fullwidth');
        sidebarToggle.classList.remove('rotated');
      }
    });

    // Exponer funciones globalmente
    window.mostrarFormularioAgregar = mostrarFormularioAgregar;
    window.mostrarFormularioInscripcion = mostrarFormularioInscripcion;
    window.actualizarParticipacion = actualizarParticipacion;
    window.editarEvento = editarEvento;
    window.eliminarEvento = eliminarEvento;
    window.eliminarInscripcion = eliminarInscripcion;
    window.exportEventos = exportEventos;
    window.exportInscripciones = exportInscripciones;

    // Inicializar
    init();

    /****************************
     * Accessibility: close sidebar with ESC
     ****************************/
    window.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') {
        if (sidebar.classList.contains('visible')) closeSidebarMobile();
      }
    });
  </script>
</body>

</html>