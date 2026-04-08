<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $title ?> | Absensi SMK Negeri 6 Surakarta</title>

  <!-- Google Fonts: Inter -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="<?=base_url()?>assets/plugins/fontawesome-free/css/all.min.css">
  <!-- OverlayScrollbars -->
  <link rel="stylesheet" href="<?=base_url()?>assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Default Plugins CSS -->
  <link rel="stylesheet" href="<?=base_url()?>assets/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="<?=base_url()?>assets/plugins/sweetalert2/sweetalert2.min.css">
  <!-- Page Specific CSS -->
  <?= $this->renderSection('css'); ?>
  
  <!-- Theme style -->
  <link rel="stylesheet" href="<?=base_url()?>assets/css/adminlte.min.css">
  <link rel="icon" type="image/png" href="<?=base_url()?>images/logo-smkn6.png">

  <style>
    :root {
      --primary-color: #1A56DB;
      --accent-color: #F5A623;
      --bg-sidebar: #FFFFFF;
      --bg-content: #F9FAFB;
      --border-color: #E5E7EB;
      --text-main: #111827;
      --text-muted: #6B7280;
    }

    body {
      font-family: 'Inter', sans-serif !important;
      background-color: var(--bg-content);
      color: var(--text-main);
      -webkit-font-smoothing: antialiased;
    }

    /* Core Layout Overrides */
    .main-sidebar {
      background-color: var(--bg-sidebar) !important;
      border-right: 1px solid var(--border-color) !important;
      box-shadow: none !important;
    }

    .main-header {
      border-bottom: 1px solid var(--border-color) !important;
      background-color: #FFFFFF !important;
      box-shadow: 0 1px 2px rgba(0,0,0,0.06);
    }

    .content-wrapper {
      background-color: var(--bg-content) !important;
      background-image: none !important;
      padding: 0 1.5rem 2rem !important;
    }

    /* Sidebar Styling */
    .brand-link {
      background-color: #FFFFFF !important;
      border-bottom: 1px solid var(--border-color) !important;
      height: 57px;
      display: flex;
      align-items: center;
      padding: 0 20px !important;
      color: var(--text-main) !important;
    }

    .brand-link .brand-image {
      opacity: 1;
      margin-left: 0;
      float: none;
      max-height: 32px;
    }

    .brand-text {
      font-weight: 700 !important;
      font-size: 1.1rem;
      margin-left: 10px;
    }

    .nav-sidebar .nav-item {
      margin: 2px 8px;
    }

    .nav-sidebar .nav-link {
      border-radius: 6px !important;
      padding: 10px 16px !important;
      color: #374151 !important;
      font-weight: 500;
      transition: background-color 0.2s, color 0.2s;
      position: relative;
    }

    .nav-sidebar .nav-link i {
      color: #6B7280;
      margin-right: 12px;
      font-size: 1.1rem;
    }

    .nav-sidebar .nav-link:hover {
      background-color: #F3F4F6 !important;
    }

    .nav-sidebar .nav-link.active {
      background-color: #EBF0FD !important;
      color: var(--primary-color) !important;
      box-shadow: none !important;
    }

    .nav-sidebar .nav-link.active::before {
      content: "";
      position: absolute;
      left: -8px;
      top: 5px;
      bottom: 5px;
      width: 4px;
      background-color: var(--accent-color);
      border-radius: 0 4px 4px 0;
    }

    .nav-sidebar .nav-link.active i {
      color: var(--primary-color) !important;
    }

    /* Topbar */
    .topbar-app-name {
      font-weight: 300;
      color: var(--text-muted);
      margin-left: 10px;
      font-size: 1.1rem;
    }

    .user-panel-topbar {
      color: var(--text-main);
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    /* Content Styling */
    .content-header {
      padding: 24px 0 12px !important;
    }

    .page-title {
      font-weight: 700;
      color: var(--text-main);
      font-size: 1.5rem;
      margin: 0;
    }

    /* Footer */
    .main-footer {
      background-color: #FFFFFF !important;
      border-top: 1px solid var(--border-color) !important;
      color: var(--text-muted);
      font-size: 0.875rem;
      padding: 1rem 1.5rem;
    }

    /* General Interior Page Styles (Filament-like) */
    .card {
      border: 1px solid var(--border-color);
      box-shadow: 0 1px 3px rgba(0,0,0,0.08);
      border-radius: 8px;
      background: #FFFFFF;
      margin-bottom: 1.5rem;
    }

    .card-header {
      background-color: #FFFFFF !important;
      border-bottom: 1px solid var(--border-color) !important;
      padding: 16px 24px !important;
    }

    .card-title {
      font-size: 1.1rem;
      font-weight: 600;
      color: var(--text-main);
    }

    .card-body {
      padding: 24px !important;
    }

    .table {
      width: 100% !important;
      border: 1px solid var(--border-color);
      border-radius: 8px;
    }

    .table thead th {
      background-color: #F8FAFC !important;
      border-bottom: 2px solid var(--border-color) !important;
      color: #475569 !important;
      font-size: 0.75rem;
      text-transform: uppercase;
      letter-spacing: 0.05em;
      font-weight: 600;
      padding: 12px 16px !important;
    }

    .table tbody td {
      padding: 12px 16px !important;
      color: #334155;
      font-size: 0.875rem;
      vertical-align: middle;
      border-bottom: 1px solid var(--border-color);
    }

    .table tr:hover {
      background-color: #F8FAFC !important;
    }

    /* Form Styles */
    .form-control {
      border: 1px solid var(--border-color);
      border-radius: 6px;
      height: 42px;
      font-size: 0.875rem;
      padding: 8px 12px;
      transition: all 0.2s;
    }

    .form-control:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 3px rgba(26, 86, 219, 0.1);
      outline: none;
    }

    label {
      font-weight: 500;
      color: #374151;
      font-size: 0.875rem;
      margin-bottom: 6px;
    }

    /* Button Styles */
    .btn-primary {
      background-color: var(--primary-color) !important;
      border-color: var(--primary-color) !important;
      font-weight: 500;
      padding: 8px 16px;
      border-radius: 6px;
    }

    .btn-secondary, .btn-default, .btn-light {
      background-color: #FFFFFF !important;
      border: 1px solid var(--border-color) !important;
      color: #374151 !important;
      font-weight: 500;
      padding: 8px 16px;
      border-radius: 6px;
    }

    .btn-secondary:hover {
      background-color: #F9FAFB !important;
    }

    /* Badge Styles */
    .badge {
      font-weight: 500;
      padding: 4px 8px;
      border-radius: 9999px;
    }

    .badge-success { background-color: #DCFCE7; color: #166534; }
    .badge-danger { background-color: #FEE2E2; color: #991B1B; }
    .badge-warning { background-color: #FEF3C7; color: #92400E; }
    .badge-info { background-color: #E0F2FE; color: #075985; }

    /* Flash Message / Alerts */
    .alert {
      border-radius: 8px;
      border: none;
      border-left: 4px solid;
      padding: 12px 20px;
      margin-bottom: 20px;
    }

    .alert-success { background-color: #F0FDF4; border-left-color: #22C55E; color: #166534; }
    .alert-danger { background-color: #FEF2F2; border-left-color: #EF4444; color: #991B1B; }
  </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">
  
  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link text-muted" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <span class="topbar-app-name">Absensi App</span>
      </li>
    </ul>

    <ul class="navbar-nav ml-auto">
      <li class="nav-item dropdown">
        <a class="nav-link user-panel-topbar" data-toggle="dropdown" href="#">
          <span><?php echo session('username'); ?></span>
          <i class="far fa-user-circle" style="font-size: 1.25rem;"></i>
        </a>
        <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right border-0 shadow-sm">
          <span class="dropdown-item dropdown-header font-weight-bold pt-3">Hi, <?=session('user_name')?></span>
          <div class="dropdown-divider"></div>
          <a href="<?= base_url('profile') ?>" class="dropdown-item py-2">
            <i class="fas fa-cog mr-2 text-muted"></i> Pengaturan Akun
          </a>
          <a href="#" class="dropdown-item py-2 text-danger" data-toggle="modal" data-target="#logoutModal">
            <i class="fas fa-power-off mr-2"></i> Logout
          </a>
        </div>
      </li>
    </ul>
  </nav>

  <!-- Sidebar -->
  <aside class="main-sidebar">
    <a href="<?=base_url()?>" class="brand-link">
      <img src="<?=base_url()?>images/logo-smkn6.png" alt="Logo" class="brand-image">
      <span class="brand-text">SMK N 6 Surakarta</span>
    </a>

    <div class="sidebar">
      <?php $uri = current_url(true);?>
      <nav class="mt-3">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="<?=base_url()?>dashboard" class="nav-link <?php if($uri->getSegment(1) == 'dashboard') { echo "active"; } ?>">
              <i class="fas fa-home"></i>
              <p>Dashboard</p>
            </a>
          </li>

          <?php if(session('user_role') == 'user') { ?>
          <li class="nav-item">
            <a href="<?=base_url()?>log" class="nav-link <?php if($uri->getSegment(1) == 'log') { echo "active"; } ?>">
              <i class="fas fa-clipboard-list"></i>
              <p>Riwayat Absensi</p>
            </a>
          </li>
          <?php } ?>

          <?php if(session('user_role') != 'user') { ?>
          <li class="nav-item">
            <a href="<?=base_url()?>category" class="nav-link <?php if($uri->getSegment(1) == 'category') { echo "active"; } ?>">
              <i class="fas fa-th-list"></i>
              <p>Daftar Kelas</p>
            </a>
          </li>
          <?php } ?>

          <?php if(session('user_role') == 'admin') { ?>
          <li class="nav-item">
            <a href="<?=base_url()?>guardian" class="nav-link <?php if($uri->getSegment(1) == 'guardian') { echo "active"; } ?>">
              <i class="fas fa-user-tie"></i>
              <p>Daftar Wali Kelas</p>
            </a>
          </li>
          <?php } ?>

          <?php if(session('user_role') == 'admin') {?>
          <li class="nav-item">
            <a href="<?=base_url()?>user" class="nav-link <?php if($uri->getSegment(1) == 'user') { echo "active"; } ?>">
              <i class="fas fa-user-graduate"></i>
              <p>Data Siswa</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?=base_url()?>admin" class="nav-link <?php if($uri->getSegment(1) == 'admin') { echo "active"; } ?>">
              <i class="fas fa-user-shield"></i>
              <p>Kelola Admin</p>
            </a>
          </li>
          <?php } ?>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- Content -->
  <div class="content-wrapper">
    <div class="content-header">
      <div class="container-fluid">
        <div class="row align-items-center">
          <div class="col-sm-6">
            <h1 class="page-title"><?= $subtitle; ?></h1>
          </div>
          <div class="col-sm-6 text-right">
            <?= $this->renderSection('action-button'); ?>
          </div>
        </div>
      </div>
    </div>

    <section class="content">
      <div class="container-fluid">
        <?= $this->renderSection('content'); ?>
      </div>
    </section>
  </div>

  <footer class="main-footer pt-3 pb-3">
    <div class="row align-items-center">
      <div class="col-md-9 mb-2 mb-md-0">
        <span class="text-sm">
          &copy; <?=date('Y')?> <a href="https://smkn6solo.sch.id/" style="color: var(--primary-color); font-weight: 500;">SMK Negeri 6 Surakarta</a>. 
          Develop by PT. Enuma Lumina Nusantara x <a href="https://mejaluarid.web.app" target="_blank" style="color: var(--primary-color); font-weight: 500;">MejaLuar</a>
        </span>
      </div>
      <div class="col-md-3 text-md-right">
        <span class="text-muted text-sm d-none d-sm-inline">Digital Attendance System</span>
      </div>
    </div>
  </footer>

  <!-- Logout Modal -->
  <div class="modal fade" id="logoutModal">
    <div class="modal-dialog modal-dialog-centered modal-sm">
      <div class="modal-content">
        <div class="modal-body text-center p-4">
          <i class="fas fa-question-circle text-muted mb-3" style="font-size: 3rem;"></i>
          <h4 class="font-weight-bold mb-2 text-dark">Konfirmasi Logout</h4>
          <p class="text-muted mb-4">Apakah Anda yakin ingin mengakhiri sesi ini?</p>
          <div class="d-flex gap-2 justify-content-center">
            <button type="button" class="btn btn-light mr-2 px-3" data-dismiss="modal" style="border-radius:6px;">Batal</button>
            <a href="<?=base_url()?>logout" class="btn btn-danger px-3" style="border-radius:6px;">Logout</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?= $this->renderSection('modal'); ?>
</div>

<script src="<?=base_url()?>assets/plugins/jquery/jquery.min.js"></script>
<script src="<?=base_url()?>assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="<?=base_url()?>assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<?= $this->renderSection('js'); ?>
<script src="<?=base_url()?>assets/js/adminlte.js"></script>
</body>
</html>


