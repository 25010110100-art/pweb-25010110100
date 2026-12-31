</div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="app-footer">
        <div class="float-end d-none d-sm-inline">Lentera Pustaka</div>
        <strong>&copy; <?= date('Y') ?> Toko Buku &amp; Alat Tulis.</strong>
    </footer>
</div>

<!-- JS Lokal -->
<script src="<?= base_url('assets/js/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/adminlte.min.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery.validate.min.js') ?>"></script>
<script src="<?= base_url('assets/js/jquery.validate.id.min.js') ?>"></script>
<script src="<?= base_url('assets/js/dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/js/dataTables.bootstrap5.min.js') ?>"></script>
<script src="<?= base_url('assets/js/sweetalert2.all.min.js') ?>"></script>
<script src="<?= base_url('assets/js/select2.min.js') ?>"></script>
<script src="<?= base_url('assets/js/select2.id.js') ?>"></script>
<script src="<?= base_url('assets/js/summernote-bs5.min.js') ?>"></script>
<script src="<?= base_url('assets/js/summernote-id-ID.min.js') ?>"></script>
<script src="<?= base_url('assets/js/cropper.min.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js') ?>"></script>

<?php if ($this->session->flashdata('success')): ?>
<script>
Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: <?= json_encode($this->session->flashdata('success')) ?>
});
</script>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
<script>
Swal.fire({
    icon: 'error',
    title: 'Gagal',
    text: <?= json_encode($this->session->flashdata('error')) ?>
});
</script>
<?php endif; ?>
</body>
</html>