
<?php $this->load->view('partials/layout_top'); ?>

<div class="mb-4">

    <h1 class="page-title">Data Mahasiswa</h1>

    <p class="text-secondary">
        Daftar mahasiswa yang tersimpan dalam database.
    </p>

</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
        <?= html_escape($this->session->flashdata('success')); ?>
    </div>
<?php endif; ?>

<div class="panel">

    <div class="table-responsive">

        <table class="table table-hover align-middle">

            <thead>
                <tr>
                    <th>No</th>
                    <th>NPM</th>
                    <th>Nama</th>
                    <th>Program Studi</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if (!empty($mahasiswa)): ?>

                    <?php $no = 1; ?>

                    <?php foreach ($mahasiswa as $m): ?>

                    <tr>

                        <td><?= $no++; ?></td>

                        <td>
                            <?= html_escape($m->npm); ?>
                        </td>

                        <td>
                            <?= html_escape($m->nama); ?>
                        </td>

                        <td>
                            <?= html_escape($m->prodi); ?>
                        </td>

                        <td>
                            <?php if ($m->status == 'Aktif'): ?>

                                <span class="badge text-bg-success">
                                    Aktif
                                </span>

                            <?php else: ?>

                                <span class="badge text-bg-secondary">
                                    Nonaktif
                                </span>

                            <?php endif; ?>
                        </td>

                    </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5">
                            Belum ada data mahasiswa.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<?php $this->load->view('partials/footer'); ?>
