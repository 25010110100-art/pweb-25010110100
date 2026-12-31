<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title mb-0">Data Kategori</h5>
        <a href="<?= site_url('kategori/create') ?>" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="tabelKategori" class="table table-bordered table-striped align-middle w-100">
                <thead>
                    <tr>
                        <th style="width: 50px;">No</th>
                        <th>Nama</th>
                        <th>Keterangan</th>
                        <th style="width: 130px;" class="text-center">Jumlah Produk</th>
                        <th style="width: 150px;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($kategori as $row): ?>
                    <tr>
                        <td><?= $no++ ?></td>
                        <td><?= html_escape($row->kategori_name) ?></td>
                        <td><?= html_escape($row->kategori_keterangan) ?></td>
                        <td class="text-center"><?= (int) $row->jumlah_produk ?></td>
                        <td class="text-center">
                            <a href="<?= site_url('kategori/edit/' . $row->kategori_id) ?>" class="btn btn-warning btn-sm me-1">
                                <i class="bi bi-pencil-square"></i> Ubah
                            </a>
                            <?= form_open('kategori/delete/' . $row->kategori_id, array('class' => 'd-inline form-hapus')) ?>
                                <button type="submit" class="btn btn-danger btn-sm" data-nama="<?= html_escape($row->kategori_name) ?>">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            <?= form_close() ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    $('#tabelKategori').DataTable({
        language: {
            url: '<?= base_url('assets/js/dataTables.id.json') ?>'
        }
    });

    $(document).on('submit', '.form-hapus', function (e) {
        e.preventDefault();
        var form = this;
        var nama = $(form).find('button[type="submit"]').data('nama');

        Swal.fire({
            title: 'Hapus kategori?',
            text: 'Kategori "' + nama + '" akan dihapus permanen.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then(function (result) {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });
});
</script>