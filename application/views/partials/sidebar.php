
<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$active_menu = isset($active_menu) ? $active_menu : '';
?>

<aside class="sidebar" id="sidebar">

    <h6 class="sidebar-heading">
        MENU UTAMA
    </h6>

    <a href="<?= site_url('dashboard'); ?>"
       class="sidebar-link <?= $active_menu == 'dashboard' ? 'active' : ''; ?>">
        <span>▦</span> Dashboard
    </a>

    <a href="<?= site_url('mahasiswa'); ?>"
       class="sidebar-link <?= $active_menu == 'mahasiswa' ? 'active' : ''; ?>">
        <span>♙</span> Data Mahasiswa
    </a>

    <a href="<?= site_url('mahasiswa/tambah'); ?>"
       class="sidebar-link <?= $active_menu == 'tambah' ? 'active' : ''; ?>">
        <span>＋</span> Tambah Mahasiswa
    </a>

    <div class="sidebar-note">
        Sistem Informasi Akademik
        <br>
        <small>CodeIgniter 3</small>
    </div>

</aside>
