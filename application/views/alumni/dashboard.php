<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= html_escape($judul); ?> - AlumniKu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= site_url('alumni'); ?>">AlumniKu</a>
        <div>
            <a href="<?= site_url('alumni'); ?>" class="btn btn-light btn-sm">Dashboard</a>
            <a href="<?= site_url('alumni/daftar'); ?>" class="btn btn-light btn-sm">Data Alumni</a>
        </div>
    </div>
</nav>

<div class="container py-5">
    <div class="p-5 mb-4 bg-white rounded-4 shadow-sm">
        <h1 class="fw-bold text-primary">Selamat Datang di AlumniKu!</h1>
        <p class="text-secondary">
            Sistem Informasi Data Alumni untuk mengelola informasi
            alumni secara mudah dan terorganisir.
        </p>
        <a href="<?= site_url('alumni/daftar'); ?>" class="btn btn-primary">
            Lihat Data Alumni
        </a>
        <a href="<?= site_url('alumni/tambah'); ?>" class="btn btn-outline-primary">
            Tambah Alumni
        </a>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <p class="text-secondary mb-1">Total Data Alumni</p>
                    <h2 class="fw-bold text-primary">
                        <?= $total; ?>
                    </h2>
                    <small class="text-secondary">Alumni terdaftar</small>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>