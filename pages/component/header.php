<?php 
    session_start();
    if (!isset($_SESSION['is_login'])) {
        header("Location: pages/login.php");
        exit;
    }
    $current_page = basename($_SERVER['PHP_SELF']);
    $is_laporan_page = strpos($current_page, 'lap_') === 0;
    $role = $_SESSION['role'] ?? 'admin';
    $is_admin = ($role === 'admin');
    $is_finance = ($role === 'finance');
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Sistem Pencatatan Penjualan</title>
  <!-- CSS FILE -->
  <link rel="stylesheet" href="../../assets/css/bootstrap.min.css" />
  <link href="../../assets/bootstrap-datepicker/dist/css/bootstrap-datepicker.min.css" rel="stylesheet">
  <link href="../../assets/css/datatables.min.css" rel="stylesheet">
  <link rel="stylesheet" href="../../assets/css/buttons.dataTables.min.css">
  <link rel="stylesheet" href="../../assets/css/daterangepicker.min.css">
  <link href="../../assets/css/style.css" rel="stylesheet">
  <!-- JS FILE -->
  <script src="../../assets/js/jquery-3.6.4.min.js"></script>
  <script type="text/javascript" src="../../assets/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="../../assets/js/datatables.min.js"></script>
  <script src="../../assets/js/jszip.min.js"></script>
  <script src="../../assets/js/moment.min.js"></script>
  <script src="../../assets/js/dataTables.buttons.min.js"></script>
  <script src="../../assets/js/buttons.html5.min.js"></script>
  <script src="../../assets/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js"></script>
  <script src="../../assets/js/daterangepicker.min.js"></script>
</head>
<body>
  <div>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary sticky-top">
    <div class="container-fluid px-4">
        <!-- Toggle button -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <!-- Brand -->
        <a class="navbar-brand mt-2 mt-lg-0" href="#">
            <p class="fw-bold m-0 p-1">Point Of Sale</p>
        </a>
        <!-- Collapsible wrapper -->
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Left links -->
            <ul class="navbar-nav mx-auto mb-2 mb-lg-0 gap-4">

                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'dashboard.php' ? 'active' : '' ?>" 
                       href="/pages/dashboard.php">Dashboard</a>
                </li>

                <?php if ($is_admin): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'produk.php' ? 'active' : '' ?>"
                       href="/pages/produk/produk.php">Produk</a>
                </li>
                <?php endif; ?>

                <?php if (!$is_finance): ?>
                <li class="nav-item">
                    <a class="nav-link <?= $current_page == 'transaksi.php' ? 'active' : '' ?>"
                       href="/pages/transaksi/transaksi.php">Transaksi</a>
                </li>
                <?php endif; ?>

                <!-- Dropdown Laporan -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle <?= $is_laporan_page ? 'active' : '' ?>"
                       href="#" id="laporanDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                       Laporan
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="laporanDropdown">
                        <li><a class="dropdown-item" href="/pages/laporan/lap_penjualan_harian.php">Laporan Penjualan Harian</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="/pages/laporan/lap_penjualan_bulanan.php">Laporan Penjualan Bulanan</a></li>
                    </ul>
                </li>

            </ul>
        </div>

        <!-- Right elements -->
        <div class="d-flex align-items-center">
            <ul class="navbar-nav mb-2 mb-lg-0">
                <li class="nav-item dropdown">
                    <a class="nav-link active dropdown-toggle fw-bold"
                       href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Hi, <?= isset($_SESSION['nama_pengguna']) ? htmlspecialchars($_SESSION['nama_pengguna']) : 'User'; ?>
                        <i class="fas fa-user ms-1"></i>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                        <li><a class="dropdown-item" href="#">View Profile</a></li>
                        <li><a class="dropdown-item" href="#" id="actLogout">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>