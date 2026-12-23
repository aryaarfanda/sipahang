<div class="page-header">
    <div>
        <h2 class="page-title">Data Harga Bahan Pokok</h2>
        <p class="page-subtitle">Data historis bulanan harga lima komoditas penelitian bersumber dari PIHPS Nasional.</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <button type="button" class="btn btn-secondary-dark" data-bs-toggle="modal" data-bs-target="#importCsvModal">
            <i data-lucide="file-spreadsheet"></i> Impor PIHPS (.xlsx / .csv)
        </button>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
            <i data-lucide="plus"></i> Tambah Harga
        </button>
    </div>
</div>

<?php if (!empty($simulationCount)): ?>
<div class="callout-note warning mb-3">
    <i data-lucide="alert-triangle"></i>
    <div class="d-flex justify-content-between align-items-center w-100 flex-wrap gap-2">
        <div>
            <strong><?= (int) $simulationCount ?> baris berlabel <code>[SIMULASI]</code> terdeteksi.</strong> Data ini hanya untuk uji coba sementara tampilan, Regresi, dan Prophet. Begitu file PIHPS asli tersedia, Anda bisa langsung mengimpornya dan mencentang opsi hapus simulasi otomatis.
        </div>
        <form method="POST" action="<?= e(url('/harga/clear-simulation')) ?>"
              data-confirm-delete="<?= (int) $simulationCount ?> baris harga berlabel [SIMULASI] (data inflasi BPS &amp; Solar tetap aman)">
            <?= Csrf::field() ?>
            <button type="submit" class="btn btn-secondary-dark py-1 px-3" style="font-size:12.5px;border-color:rgba(239,68,68,.45);color:#FCA5A5;">
                <i data-lucide="trash-2"></i> Hapus Semua Simulasi
            </button>
        </form>
    </div>
</div>
<?php endif; ?>

<div class="card-panel">
    <div class="table-toolbar">
        <form method="GET" action="<?= e(url('/harga')) ?>" class="filter-form">
            <div>
                <label class="form-label mb-1">Komoditas</label>
                <select name="komoditas" class="form-select input-sm-dark" style="min-width:210px;">
                    <option value="">Semua Komoditas</option>
                    <?php foreach ($commodities as $c): ?>
                        <option value="<?= (int) $c['id_komoditas'] ?>" <?= $selectedCommodity === (int) $c['id_komoditas'] ? 'selected' : '' ?>>
                            <?= e($c['nama_komoditas']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="form-label mb-1">Dari Bulan</label>
                <input type="month" name="dari" value="<?= e($fromRaw) ?>" class="form-control input-sm-dark">
            </div>
            <div>
                <label class="form-label mb-1">Sampai Bulan</label>
                <input type="month" name="sampai" value="<?= e($toRaw) ?>" class="form-control input-sm-dark">
            </div>
            <div>
                <label class="form-label mb-1">Cari</label>
                <input type="text" name="q" value="<?= e($search) ?>" class="form-control input-sm-dark" placeholder="Sumber / periode">
            </div>
            <button type="submit" class="btn btn-secondary-dark"><i data-lucide="filter"></i> Filter</button>
            <a href="<?= e(url('/harga')) ?>" class="btn btn-secondary-dark">Reset</a>
        </form>
        <span style="font-size:12.5px;color:#94A3B8;">Total: <strong style="color:#F8FAFC;"><?= $total ?></strong> baris</span>
    </div>

    <?php if (!empty($items)): ?>
        <div class="table-responsive-dark">
            <table class="table-dark-custom">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Komoditas</th>
                        <th class="text-end">Harga</th>
                        <th>Satuan</th>
                        <th>Sumber Data</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $row): ?>
                        <tr>
                            <td class="td-primary"><?= e(format_periode_id($row['periode'])) ?></td>
                            <td class="td-primary">
                                <span class="commodity-mini-dot" style="background-color:<?= e(commodity_color((int) $row['id_komoditas'])) ?>;"></span>
                                <?= e($row['nama_komoditas']) ?>
                            </td>
                            <td class="td-num td-primary"><?= e(format_rupiah($row['harga'])) ?></td>
                            <td>/ <?= e($row['satuan']) ?></td>
                            <td><?= e($row['sumber_data'] ?? '-') ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn-icon-action" title="Edit"
                                            onclick="openEditPrice(<?= (int) $row['id_harga'] ?>, <?= (int) $row['id_komoditas'] ?>, '<?= e(substr($row['periode'], 0, 7)) ?>', '<?= e($row['harga']) ?>', '<?= e(addslashes((string) ($row['sumber_data'] ?? ''))) ?>')">
                                        <i data-lucide="pencil"></i>
                                    </button>
                                    <form method="POST" action="<?= e(url('/harga/' . $row['id_harga'] . '/delete')) ?>"
                                          data-confirm-delete="harga <?= e($row['nama_komoditas']) ?> <?= e(format_periode_id($row['periode'])) ?>">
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

        <div class="pagination-bar">
            <span>Halaman <?= $page ?> dari <?= $totalPages ?></span>
            <div class="pagination-links">
                <?php for ($p = max(1, $page - 2); $p <= min($totalPages, $page + 2); $p++): ?>
                    <a class="page-link-btn <?= $p === $page ? 'active' : '' ?>"
                       href="<?= e(url('/harga?' . http_build_query(['komoditas' => $selectedCommodity ?? '', 'q' => $search, 'dari' => $fromRaw, 'sampai' => $toRaw, 'page' => $p]))) ?>">
                        <?= $p ?>
                    </a>
                <?php endfor; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-state-icon"><i data-lucide="shopping-basket"></i></div>
            <h3>Belum Ada Data Harga Bahan Pokok</h3>
            <p>Tambahkan harga historis per komoditas secara manual atau impor batch melalui file CSV.</p>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="<?= e(url('/harga')) ?>">
            <?= Csrf::field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Tambah Data Harga</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Komoditas</label>
                    <select name="id_komoditas" class="form-select" required>
                        <option value="">— Pilih Komoditas —</option>
                        <?php foreach ($commodities as $c): ?>
                            <option value="<?= (int) $c['id_komoditas'] ?>" <?= $selectedCommodity === (int) $c['id_komoditas'] ? 'selected' : '' ?>>
                                <?= e($c['nama_komoditas']) ?> (<?= e($c['satuan']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Periode (Bulan &amp; Tahun)</label>
                    <input type="month" name="periode" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" step="0.01" min="1" name="harga" class="form-control" placeholder="Contoh: 13500" required>
                </div>
                <div class="mb-1">
                    <label class="form-label">Sumber Data</label>
                    <input type="text" name="sumber_data" class="form-control" value="PIHPS Nasional">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary-dark" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Data</button>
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
                <h5 class="modal-title">Ubah Data Harga</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Komoditas</label>
                    <select name="id_komoditas" id="editKomoditas" class="form-select" required>
                        <?php foreach ($commodities as $c): ?>
                            <option value="<?= (int) $c['id_komoditas'] ?>">
                                <?= e($c['nama_komoditas']) ?> (<?= e($c['satuan']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Periode (Bulan &amp; Tahun)</label>
                    <input type="month" name="periode" id="editPeriode" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number" step="0.01" min="1" name="harga" id="editHarga" class="form-control" required>
                </div>
                <div class="mb-1">
                    <label class="form-label">Sumber Data</label>
                    <input type="text" name="sumber_data" id="editSumber" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary-dark" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Import PIHPS XLSX/CSV -->
<div class="modal fade" id="importCsvModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" method="POST" action="<?= e(url('/harga/import/preview')) ?>" enctype="multipart/form-data">
            <?= Csrf::field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Impor File Harga Bahan Pokok (Format Asli PIHPS / CSV Standar)</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p style="font-size:13px;color:#CBD5E1;">
                    Mendukung <strong>file unduhan asli PIHPS Nasional</strong> (<code>.xlsx</code> atau <code>.csv</code> dengan komoditas per baris &amp; tanggal per kolom) maupun format vertikal standar (<code>komoditas,periode,harga,sumber_data</code>). Data akan ditampilkan dalam halaman <strong>pratinjau</strong> terlebih dahulu sebelum disimpan.
                </p>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Metode Agregasi Bulanan</label>
                        <select name="aggregation" class="form-select">
                            <option value="mean" selected>Rata-rata Bulanan (Mean)</option>
                            <option value="last">Harga Akhir Periode (Last Available)</option>
                        </select>
                        <span class="form-text-muted">Digunakan bila file PIHPS berisi banyak tanggal harian dalam 1 bulan.</span>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Label Sumber Data</label>
                        <input type="text" name="sumber_data" class="form-control" value="PIHPS Nasional">
                    </div>
                </div>
                <div class="mb-2">
                    <label class="form-label">Pilih File (.xlsx atau .csv, maks. 5 MB)</label>
                    <input type="file" name="import_file" class="form-control" accept=".xlsx,.csv" required>
                </div>
                <div class="mt-3 p-3" style="background:#0B0F19;border:1px solid #263244;border-radius:8px;font-size:12px;color:#94A3B8;">
                    <strong style="color:#C7D2FE;">Pemetaan otomatis 5 komoditas PIHPS:</strong><br>
                    <code>Beras Kualitas Super I</code> → Beras Super I ·
                    <code>Gula Pasir Lokal</code> → Gula Pasir Lokal ·
                    <code>Minyak Goreng Kemasan Bermerk 1</code> → Minyak Goreng Kemasan Bermerk I ·
                    <code>Telur Ayam Ras Segar</code> → Telur Ayam Ras Segar ·
                    <code>Bawang Merah Ukuran Sedang</code> → Bawang Merah Sedang
                    <?php if (isset($pythonOnline) && !$pythonOnline): ?>
                        <div class="mt-2" style="color:#FCD34D;">⚠ Layanan Python sedang offline — gunakan <code>.csv</code> atau nyalakan <code>python-service/main.py</code> untuk membaca <code>.xlsx</code>.</div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary-dark" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary"><i data-lucide="eye"></i> Lanjut ke Pratinjau</button>
            </div>
        </form>
    </div>
</div>

<?php
$baseUrl = url('/harga');
$pageScripts = <<<HTML
<script>
function openEditPrice(id, cid, periode, harga, sumber) {
    document.getElementById('editForm').action = '{$baseUrl}/' + id + '/update';
    document.getElementById('editKomoditas').value = cid;
    document.getElementById('editPeriode').value = periode;
    document.getElementById('editHarga').value = harga;
    document.getElementById('editSumber').value = sumber;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
HTML;
?>

