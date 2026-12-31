<?php
$action = ($mode === 'edit')
    ? 'kategori/edit/' . $item->kategori_id
    : 'kategori/create';

$val_nama = set_value('kategori_name', $item ? $item->kategori_name : '');
$val_ket  = set_value('kategori_keterangan', $item ? $item->kategori_keterangan : '');
?>

<div class="card shadow-sm">
    <div class="card-header">
        <h5 class="card-title mb-0"><?= html_escape($title) ?></h5>
    </div>
    <?= form_open($action, array('id' => 'formKategori')) ?>
        <div class="card-body">
            <div class="mb-3">
                <label for="kategori_name" class="form-label">Nama Kategori <span class="text-danger">*</span></label>
                <input
                    type="text"
                    name="kategori_name"
                    id="kategori_name"
                    class="form-control <?= form_error('kategori_name') ? 'is-invalid' : '' ?>"
                    value="<?= $val_nama ?>"
                    maxlength="50"
                    placeholder="Contoh: Buku Fiksi"
                >
                <?= form_error('kategori_name', '<div class="invalid-feedback d-block">', '</div>') ?>
            </div>

            <div class="mb-3">
                <label for="kategori_keterangan" class="form-label">Keterangan</label>
                <textarea
                    name="kategori_keterangan"
                    id="kategori_keterangan"
                    rows="3"
                    class="form-control <?= form_error('kategori_keterangan') ? 'is-invalid' : '' ?>"
                    maxlength="255"
                    placeholder="Deskripsi singkat kategori..."
                ><?= $val_ket ?></textarea>
                <?= form_error('kategori_keterangan', '<div class="invalid-feedback d-block">', '</div>') ?>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-between">
            <a href="<?= site_url('kategori') ?>" class="btn btn-secondary">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i> Simpan
            </button>
        </div>
    <?= form_close() ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    $('#formKategori').validate({
        rules: {
            kategori_name: {
                required: true,
                minlength: 3,
                maxlength: 50
            },
            kategori_keterangan: {
                maxlength: 255
            }
        },
        messages: {
            kategori_name: {
                required: 'Nama Kategori wajib diisi.',
                minlength: 'Nama Kategori minimal 3 karakter.',
                maxlength: 'Nama Kategori maksimal 50 karakter.'
            },
            kategori_keterangan: {
                maxlength: 'Keterangan maksimal 255 karakter.'
            }
        },
        errorElement: 'div',
        errorClass: 'invalid-feedback d-block',
        highlight: function (element) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element) {
            $(element).removeClass('is-invalid');
        }
    });
});
</script>