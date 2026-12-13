<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
    <div class="container-fluid">
        <button class="btn btn-outline-light d-lg-none me-2" type="button" id="sidebarToggle">☰</button>
        <a class="navbar-brand fw-bold" href="<?= site_url('dashboard'); ?>">Akademik App</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topNavbar">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="topNavbar">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('dashboard'); ?>">Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?= site_url('mahasiswa'); ?>">Mahasiswa</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
