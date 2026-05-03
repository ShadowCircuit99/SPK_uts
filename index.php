<?php
// Ambil halaman
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Header
include 'views/layout/header.php';

// ROUTING
switch ($page) {

    case 'home':
    default:
        include 'views/home.php';
        break;

    case 'kriteria':
        require_once 'config/koneksi.php';
        include 'views/crud_kriteria.php';
        break;

    case 'alternatif':
        require_once 'config/koneksi.php';
        include 'views/crud_alternatif.php';
        break;

    case 'nilai':
        require_once 'config/koneksi.php';
        include 'views/crud_nilai.php';
        break;

    case 'input_ahp':
        require_once 'config/koneksi.php';
        include 'views/input_ahp.php';
        break;

    case 'simpan_ahp':
        require_once 'config/koneksi.php';
        include 'controllers/AhpController.php';
        include 'views/simpan_ahp.php';
        break;

    // =============================
    // DASHBOARD BARU (INI INTI)
    // =============================

    case 'ahp':
        require_once 'config/koneksi.php';
        include 'controllers/AhpController.php';
        include 'views/ahp.php';
        break;

    case 'saw':
        require_once 'config/koneksi.php';
        include 'controllers/AhpController.php';
        include 'controllers/SawController.php';
        include 'views/saw.php';
        break;

    case 'hasil':
        require_once 'config/koneksi.php';
        include 'controllers/AhpController.php';
        include 'controllers/SawController.php';
        include 'views/hasil.php';
        break;
}

// Footer
include 'views/layout/footer.php';
?>