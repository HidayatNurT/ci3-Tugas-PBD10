
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$total = isset($total) ? (int) $total : 0;
$aktif = isset($aktif) ? (int) $aktif : 0;
$nonaktif = isset($nonaktif) ? (int) $nonaktif : 0;

$this->load->view('partials/layout_top');
?>

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>
        <h1 class="page-title">Dashboard</h1>

        <p class="text-secondary">
            Ringkasan data akademik mahasiswa.
        </p>
    </div>

</div>

<!-- Statistik Mahasiswa -->
<div class="row g-3 mb-4">

    <div class="col-12 col-md-4">
        <div class="stat-card">
            <h6>Total Mahasiswa</h6>

            <h2><?= $total; ?></h2>

            <small>Seluruh mahasiswa</small>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="stat-card stat-green">
            <h6>Mahasiswa Aktif</h6>

            <h2><?= $aktif; ?></h2>

            <small>Status aktif</small>
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="stat-card stat-orange">
            <h6>Mahasiswa Nonaktif</h6>

            <h2><?= $nonaktif; ?></h2>

            <small>Status nonaktif</small>
        </div>
    </div>

</div>

<div class="panel">

    <h5>Selamat Datang!</h5>

    <p>
        Selamat datang di Dashboard Akademik Mahasiswa.
        Gunakan menu di sebelah kiri untuk mengelola
        data mahasiswa.
    </p>

</div>

<?php $this->load->view('partials/footer'); ?>
