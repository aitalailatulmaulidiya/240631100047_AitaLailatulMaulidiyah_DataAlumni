<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Alumni - AlumniKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('alumni'); ?>">AlumniKu</a>
    </div>
</nav>

<div class="container py-5">
    <div class="card border-0 shadow-sm rounded-4 mx-auto" style="max-width:650px;">
        <div class="card-body p-4">
            <h3 class="fw-bold mb-4">Edit Data Alumni</h3>

            <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= html_escape($this->session->flashdata('error')); ?>
                </div>
            <?php endif; ?>

            <form method="post" action="<?= site_url('alumni/edit/'.$alumni->id); ?>">
                <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>"
                       value="<?= $this->security->get_csrf_hash(); ?>">

                <div class="mb-3">
                    <label class="form-label">Nama Alumni</label>
                    <input type="text" name="nama" class="form-control"
                           value="<?= set_value('nama', $alumni->nama); ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun Masuk</label>
                    <input type="number" name="tahun_masuk" class="form-control"
                           value="<?= set_value('tahun_masuk', $alumni->tahun_masuk); ?>"
                           min="1901" max="2155" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Tahun Lulus</label>
                    <input type="number" name="tahun_lulus" class="form-control"
                           value="<?= set_value('tahun_lulus', $alumni->tahun_lulus); ?>"
                           min="1901" max="2155" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Pekerjaan Saat Ini</label>
                    <input type="text" name="pekerjaan" class="form-control"
                           value="<?= set_value('pekerjaan', $alumni->pekerjaan); ?>" required>
                </div>

                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                <a href="<?= site_url('alumni/daftar'); ?>" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>