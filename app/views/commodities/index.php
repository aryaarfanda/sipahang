<div class="page-header">
    <div>
        <h2 class="page-title">Data Komoditas</h2>
        <p class="page-subtitle">Daftar master komoditas bahan pokok yang menjadi variabel dependen (Y1–Y5) penelitian.</p>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
        <i data-lucide="plus"></i> Tambah Komoditas
    </button>
</div>

<div class="callout-note mb-3">
    <i data-lucide="info"></i>
    <div>
        Penelitian ini berfokus pada <strong>5 komoditas utama</strong> (Beras Super I, Gula Pasir Lokal, Minyak Goreng Kemasan Bermerk I, Telur Ayam Ras Segar, dan Bawang Merah Sedang). Sesuaikan satuan dengan dataset resmi PIHPS Nasional sebelum memasukkan harga historis.
    </div>
</div>

<div class="card-panel">
    <div class="table-responsive-dark">
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Komoditas</th>
                    <th>Satuan</th>
                    <th class="text-end">Data Harga</th>
                    <th class="text-end">Harga Terbaru</th>
                    <th class="text-end">Total Runs</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($items as $c): ?>
                    <tr>
                        <td>#<?= (int) $c['id_komoditas'] ?></td>
                        <td class="td-primary">
                            <span class="commodity-mini-dot" style="background-color:<?= e(commodity_color((int) $c['id_komoditas'])) ?>;"></span>
                            <?= e($c['nama_komoditas']) ?>
                            <?php if (!empty($c['deskripsi'])): ?>
                                <div style="font-size:11.5px;color:#94A3B8;font-weight:400;"><?= e($c['deskripsi']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><?= e($c['satuan']) ?></td>
                        <td class="td-num"><?= (int) $c['total_data'] ?> bln</td>
                        <td class="td-num td-primary"><?= $c['harga_terbaru'] !== null ? e(format_rupiah($c['harga_terbaru'])) : '-' ?></td>
                        <td class="td-num"><?= (int) $c['total_runs'] ?></td>
                        <td><?= status_badge_html((string) $c['status']) ?></td>
                        <td class="text-end">
                            <div class="d-inline-flex gap-1">
                                <a href="<?= e(url('/harga?komoditas=' . $c['id_komoditas'])) ?>" class="btn-icon-action" title="Lihat Data Harga">
                                    <i data-lucide="shopping-basket"></i>
                                </a>
                                <button type="button" class="btn-icon-action" title="Edit"
                                        onclick="openEditCommodity(<?= (int) $c['id_komoditas'] ?>, '<?= e(addslashes((string) $c['nama_komoditas'])) ?>', '<?= e(addslashes((string) $c['satuan'])) ?>', '<?= e(addslashes((string) ($c['deskripsi'] ?? ''))) ?>', '<?= e($c['status']) ?>')">
                                    <i data-lucide="pencil"></i>
                                </button>
                                <form method="POST" action="<?= e(url('/komoditas/' . $c['id_komoditas'] . '/delete')) ?>"
                                      data-confirm-delete="komoditas <?= e($c['nama_komoditas']) ?>">
                                    <?= Csrf::field() ?>
                                    <button type="submit" class="btn-icon-action danger" title="Hapus">
                                        <i data-lucide="trash-2"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="<?= e(url('/komoditas')) ?>">
            <?= Csrf::field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Tambah Komoditas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Komoditas</label>
                    <input type="text" name="nama_komoditas" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Satuan</label>
                    <input type="text" name="satuan" class="form-control" placeholder="Contoh: kg, liter" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control" rows="2"></textarea>
                </div>
                <div class="mb-1">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary-dark" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" id="editForm" method="POST" action="">
            <?= Csrf::field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Ubah Komoditas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nama Komoditas</label>
                    <input type="text" name="nama_komoditas" id="editNama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Satuan</label>
                    <input type="text" name="satuan" id="editSatuan" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" id="editDeskripsi" class="form-control" rows="2"></textarea>
                </div>
                <div class="mb-1">
                    <label class="form-label">Status</label>
                    <select name="status" id="editStatus" class="form-select">
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary-dark" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<?php
$baseUrl = url('/komoditas');
$pageScripts = <<<HTML
<script>
function openEditCommodity(id, nama, satuan, deskripsi, status) {
    document.getElementById('editForm').action = '{$baseUrl}/' + id + '/update';
    document.getElementById('editNama').value = nama;
    document.getElementById('editSatuan').value = satuan;
    document.getElementById('editDeskripsi').value = deskripsi;
    document.getElementById('editStatus').value = status;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
HTML;
?>

