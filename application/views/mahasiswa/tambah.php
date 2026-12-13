<?php $this->load->view('partials/layout_top'); ?>

<div class="mb-4">
    <h1 class="page-title">Tambah Mahasiswa</h1>
    <p class="text-secondary">Masukkan data mahasiswa baru.</p>
</div>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger">
        <?= html_escape($this->session->flashdata('error')); ?>
    </div>
<?php endif; ?>

<div class="panel">
    <?= form_open('mahasiswa/tambah'); ?>

    <div class="mb-3">
        <label for="npm" class="form-label">NPM</label>
        <input type="text" class="form-control" id="npm" name="npm" value="<?= set_value('npm'); ?>" required>
        <?= form_error('npm', '<div class="text-danger small">', '</div>'); ?>
    </div>

    <div class="mb-3">
        <label for="nama" class="form-label">Nama</label>
        <input type="text" class="form-control" id="nama" name="nama" value="<?= set_value('nama'); ?>" required>
        <?= form_error('nama', '<div class="text-danger small">', '</div>'); ?>
    </div>

    <div class="mb-3">
        <label for="prodi" class="form-label">Program Studi</label>
        <input type="text" class="form-control" id="prodi" name="prodi" value="<?= set_value('prodi'); ?>" required>
        <?= form_error('prodi', '<div class="text-danger small">', '</div>'); ?>
    </div>

    <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select class="form-select" id="status" name="status" required>
            <option value="Aktif" <?= set_select('status', 'Aktif', TRUE); ?>>Aktif</option>
            <option value="Nonaktif" <?= set_select('status', 'Nonaktif'); ?>>Nonaktif</option>
        </select>
        <?= form_error('status', '<div class="text-danger small">', '</div>'); ?>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="<?= site_url('mahasiswa'); ?>" class="btn btn-secondary">Batal</a>

    <?= form_close(); ?>
</div>

<?php $this->load->view('partials/footer'); ?>
