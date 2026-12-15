<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Alumni - AlumniKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('alumni'); ?>">AlumniKu</a>
        <a href="<?= site_url('alumni'); ?>" class="btn btn-light btn-sm">Dashboard</a>
    </div>
</nav>

<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold">Data Alumni</h2>
            <p class="text-secondary">Daftar seluruh alumni yang terdaftar.</p>
        </div>
        <a href="<?= site_url('alumni/tambah'); ?>" class="btn btn-primary">
            + Tambah Alumni
        </a>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success">
            <?= html_escape($this->session->flashdata('success')); ?>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger">
            <?= html_escape($this->session->flashdata('error')); ?>
        </div>
    <?php endif; ?>

    <form method="get" action="<?= site_url('alumni/daftar'); ?>" class="mb-3">
        <div class="input-group">
            <input type="text" name="keyword" class="form-control"
                   placeholder="Cari nama atau pekerjaan..."
                   value="<?= html_escape($keyword); ?>">
            <button class="btn btn-primary" type="submit">Cari</button>
            <a href="<?= site_url('alumni/daftar'); ?>" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-primary">
                    <tr>
                        <th>No.</th>
                        <th>Nama Alumni</th>
                        <th>Tahun Masuk</th>
                        <th>Tahun Lulus</th>
                        <th>Pekerjaan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($alumni)): ?>
                        <?php $no = 1; foreach ($alumni as $a): ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= html_escape($a->nama); ?></td>
                            <td><?= html_escape($a->tahun_masuk); ?></td>
                            <td><?= html_escape($a->tahun_lulus); ?></td>
                            <td><?= html_escape($a->pekerjaan); ?></td>
                            <td>
                                <a href="<?= site_url('alumni/edit/'.$a->id); ?>"
                                   class="btn btn-warning btn-sm">Edit</a>

                                <form method="post"
                                      action="<?= site_url('alumni/hapus/'.$a->id); ?>"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                    <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>"
                                           value="<?= $this->security->get_csrf_hash(); ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                Data alumni belum ditemukan.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>