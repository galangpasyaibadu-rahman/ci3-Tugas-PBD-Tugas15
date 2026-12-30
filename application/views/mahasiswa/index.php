<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.11/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <style>
        body { background: #f3f6fb; color: #172033; }
        .page-card { border: 0; border-radius: 14px; box-shadow: 0 8px 28px rgba(23, 32, 51, .08); }
        .table-actions { white-space: nowrap; }
        .dataTables_wrapper .dataTables_filter input { margin-left: .5rem; }
    </style>
</head>
<body>
<main class="container py-5">
    <div class="card page-card">
        <div class="card-body p-4 p-md-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
                <div>
                    <h1 class="h3 mb-1">Data Mahasiswa</h1>
                    <p class="text-secondary mb-0">Kelola data mahasiswa tanpa memuat ulang halaman.</p>
                </div>
                <button type="button" class="btn btn-primary" id="btnTambah">
                    Tambah Mahasiswa
                </button>
            </div>

            <div id="notifikasi" class="alert d-none" role="alert" aria-live="polite"></div>
            <div class="table-responsive">
                <table id="tabelMahasiswa" class="table table-striped table-hover align-middle w-100">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>NIM</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Aksi</th>
                    </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</main>

<div class="modal fade" id="modalMahasiswa" tabindex="-1" aria-labelledby="judulModal" aria-hidden="true">
    <div class="modal-dialog">
        <form id="formMahasiswa" class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="judulModal">Tambah Mahasiswa</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="mahasiswaId">
                <div class="mb-3">
                    <label for="nim" class="form-label">NIM</label>
                    <input type="text" class="form-control" id="nim" maxlength="20" required>
                </div>
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama</label>
                    <input type="text" class="form-control" id="nama" maxlength="100" required>
                </div>
                <div>
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" maxlength="100" required>
                </div>
                <div id="errorForm" class="text-danger small mt-3" role="alert"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" id="btnSimpan">Simpan</button>
            </div>
        </form>
    </div>
</div>

<div class="modal fade" id="modalHapus" tabindex="-1" aria-labelledby="judulHapus" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="judulHapus">Hapus Mahasiswa</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">Yakin ingin menghapus data mahasiswa ini?</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="btnKonfirmasiHapus">Hapus</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net@1.13.11/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/datatables.net-bs5@1.13.11/js/dataTables.bootstrap5.min.js"></script>
<script>
$(function() {
    var csrfName = <?php echo json_encode($this->security->get_csrf_token_name()); ?>;
    var csrfHash = <?php echo json_encode($this->security->get_csrf_hash()); ?>;
    var urls = {
        list: <?php echo json_encode(site_url('mahasiswa/list_data')); ?>,
        create: <?php echo json_encode(site_url('mahasiswa/create')); ?>,
        update: <?php echo json_encode(site_url('mahasiswa/update')); ?>,
        remove: <?php echo json_encode(site_url('mahasiswa/delete')); ?>
    };
    var modalMahasiswa = new bootstrap.Modal(document.getElementById('modalMahasiswa'));
    var modalHapus = new bootstrap.Modal(document.getElementById('modalHapus'));
    var idHapus = null;
    var tabel = $('#tabelMahasiswa').DataTable({
        ajax: {
            url: urls.list,
            dataSrc: 'data',
            error: function() {
                tampilkanNotifikasi('Data mahasiswa gagal dimuat.', 'danger');
            }
        },
        columns: [
            { data: 'id' },
            { data: 'nim', render: $.fn.dataTable.render.text() },
            { data: 'nama', render: $.fn.dataTable.render.text() },
            { data: 'email', render: $.fn.dataTable.render.text() },
            {
                data: 'id',
                orderable: false,
                searchable: false,
                className: 'table-actions',
                render: function(id) {
                    var safeId = Number(id);
                    return '<button type="button" class="btn btn-sm btn-outline-primary me-1 btn-edit" data-id="' +
                        safeId + '">Edit</button>' +
                        '<button type="button" class="btn btn-sm btn-outline-danger btn-hapus" data-id="' +
                        safeId + '">Hapus</button>';
                }
            }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        language: {
            emptyTable: 'Belum ada data mahasiswa',
            info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ data',
            infoEmpty: 'Menampilkan 0 data',
            infoFiltered: '(disaring dari _MAX_ total data)',
            lengthMenu: 'Tampilkan _MENU_ data',
            loadingRecords: 'Memuat data...',
            processing: 'Memproses...',
            search: 'Cari:',
            zeroRecords: 'Data tidak ditemukan',
            paginate: { first: 'Pertama', last: 'Terakhir', next: 'Berikutnya', previous: 'Sebelumnya' }
        }
    });

    function tampilkanNotifikasi(pesan, jenis) {
        $('#notifikasi')
            .removeClass('d-none alert-success alert-danger')
            .addClass('alert-' + jenis)
            .text(pesan);
    }

    function sembunyikanNotifikasi() {
        $('#notifikasi').addClass('d-none').text('');
    }

    function perbaruiToken(response) {
        if (response && response.csrfHash) {
            csrfHash = response.csrfHash;
        }
    }

    function payloadForm() {
        var payload = {
            nim: $('#nim').val(),
            nama: $('#nama').val(),
            email: $('#email').val()
        };
        payload[csrfName] = csrfHash;
        if ($('#mahasiswaId').val()) {
            payload.id = $('#mahasiswaId').val();
        }
        return payload;
    }

    function kirimForm() {
        var sedangEdit = Boolean($('#mahasiswaId').val());
        var $tombol = $('#btnSimpan');
        $tombol.prop('disabled', true);
        $('#errorForm').text('');

        $.ajax({
            url: sedangEdit ? urls.update : urls.create,
            method: 'POST',
            dataType: 'json',
            data: payloadForm()
        }).done(function(response) {
            perbaruiToken(response);
            if (!response.status) {
                $('#errorForm').text(response.pesan || 'Data gagal disimpan.');
                return;
            }

            modalMahasiswa.hide();
            tabel.ajax.reload(null, false);
            tampilkanNotifikasi(response.pesan, 'success');
        }).fail(function() {
            $('#errorForm').text('Terjadi kesalahan saat menyimpan data.');
        }).always(function() {
            $tombol.prop('disabled', false);
        });
    }

    $('#btnTambah').on('click', function() {
        $('#formMahasiswa')[0].reset();
        $('#mahasiswaId').val('');
        $('#judulModal').text('Tambah Mahasiswa');
        $('#errorForm').text('');
        sembunyikanNotifikasi();
        modalMahasiswa.show();
    });

    $('#formMahasiswa').on('submit', function(event) {
        event.preventDefault();
        kirimForm();
    });

    $('#tabelMahasiswa').on('click', '.btn-edit', function() {
        var data = tabel.row($(this).closest('tr')).data();
        if (!data) {
            return;
        }

        $('#mahasiswaId').val(data.id);
        $('#nim').val(data.nim);
        $('#nama').val(data.nama);
        $('#email').val(data.email);
        $('#judulModal').text('Edit Mahasiswa');
        $('#errorForm').text('');
        sembunyikanNotifikasi();
        modalMahasiswa.show();
    });

    $('#tabelMahasiswa').on('click', '.btn-hapus', function() {
        idHapus = $(this).data('id');
        sembunyikanNotifikasi();
        modalHapus.show();
    });

    $('#btnKonfirmasiHapus').on('click', function() {
        var $tombol = $(this);
        $tombol.prop('disabled', true);
        var payload = { id: idHapus };
        payload[csrfName] = csrfHash;

        $.ajax({
            url: urls.remove,
            method: 'POST',
            dataType: 'json',
            data: payload
        }).done(function(response) {
            perbaruiToken(response);
            if (!response.status) {
                modalHapus.hide();
                tampilkanNotifikasi(response.pesan || 'Data gagal dihapus.', 'danger');
                return;
            }

            modalHapus.hide();
            tabel.ajax.reload(null, false);
            tampilkanNotifikasi(response.pesan, 'success');
        }).fail(function() {
            modalHapus.hide();
            tampilkanNotifikasi('Terjadi kesalahan saat menghapus data.', 'danger');
        }).always(function() {
            $tombol.prop('disabled', false);
            idHapus = null;
        });
    });
});
</script>
</body>
</html>
