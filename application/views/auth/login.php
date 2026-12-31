<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Lentera Pustaka</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css') ?>">
    <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
</head>
<body class="login-page bg-body-secondary">
<div class="login-box">
    <div class="login-logo">
        <a href="<?= base_url() ?>"><b>Lentera</b> Pustaka</a>
    </div>
    <div class="card card-outline card-primary shadow-sm">
        <div class="card-body login-card-body">
            <p class="login-box-msg">Silakan masuk untuk mengelola toko</p>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <?= html_escape($this->session->flashdata('error')) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
                </div>
            <?php endif; ?>

            <?= form_open('auth/proses') ?>
                <div class="input-group mb-3">
                    <div class="form-floating">
                        <input type="email" name="email" id="loginEmail" class="form-control" placeholder="Email" required>
                        <label for="loginEmail">Email</label>
                    </div>
                    <div class="input-group-text">
                        <i class="bi bi-envelope"></i>
                    </div>
                </div>

                <div class="input-group mb-3">
                    <div class="form-floating">
                        <input type="password" name="password" id="loginPassword" class="form-control" placeholder="Password" required>
                        <label for="loginPassword">Password</label>
                    </div>
                    <div class="input-group-text">
                        <i class="bi bi-lock-fill"></i>
                    </div>
                </div>

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">Masuk</button>
                </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<script src="<?= base_url('assets/js/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/adminlte.min.js') ?>"></script>
</body>
</html>