<div class="page-header">
    <div>
        <h2 class="page-title">Data Harga BBM Solar</h2>
        <p class="page-subtitle">Variabel independen X2 — harga BBM jenis Solar per liter bersumber dari PT Pertamina (Persero).</p>
    </div>
    <div class="d-flex gap-2 flex-wrap">
        <button type="button" class="btn btn-secondary-dark" data-bs-toggle="modal" data-bs-target="#importCsvModal">
            <i data-lucide="upload"></i> Impor CSV
        </button>
        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createModal">
            <i data-lucide="plus"></i> Tambah Data
        </button>
    </div>
</div>

<?php if (!empty($chartSeries)): ?>
<div class="card-panel mb-3">
    <div class="card-panel-header">
        <div>
            <h3 class="card-panel-title"><i data-lucide="fuel"></i> Grafik Harga <?= e($defaultType) ?></h3>
            <p class="card-panel-desc">Maksimal 36 periode terakhir (Rupiah per liter).</p>
        </div>
    </div>
    <div class="chart-box-sm"><canvas id="solarChart"></canvas></div>
</div>
<?php endif; ?>

<div class="card-panel">
    <div class="table-toolbar">
        <form method="GET" action="<?= e(url('/solar')) ?>" class="filter-form">
            <div>
                <label class="form-label mb-1">Cari</label>
                <input type="text" name="q" value="<?= e($search) ?>" class="form-control input-sm-dark" placeholder="Jenis / sumber / periode">
            </div>
            <div>
                <label class="form-label mb-1">Dari Bulan</label>
                <input type="month" name="dari" value="<?= e($fromRaw) ?>" class="form-control input-sm-dark">
            </div>
            <div>
                <label class="form-label mb-1">Sampai Bulan</label>
                <input type="month" name="sampai" value="<?= e($toRaw) ?>" class="form-control input-sm-dark">
            </div>
            <button type="submit" class="btn btn-secondary-dark"><i data-lucide="filter"></i> Filter</button>
            <a href="<?= e(url('/solar')) ?>" class="btn btn-secondary-dark">Reset</a>
        </form>
        <span style="font-size:12.5px;color:#94A3B8;">Total: <strong style="color:#F8FAFC;"><?= $total ?></strong> baris</span>
    </div>

    <?php if (!empty($items)): ?>
        <div class="table-responsive-dark">
            <table class="table-dark-custom">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Jenis BBM</th>
                        <th class="text-end">Harga / Liter</th>
                        <th>Sumber Data</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $row): ?>
                        <tr>
                            <td class="td-primary"><?= e(format_periode_id($row['periode'])) ?></td>
                            <td><span class="badge-status badge-info"><?= e($row['jenis_bbm']) ?></span></td>
                            <td class="td-num td-primary"><?= e(format_rupiah($row['harga'])) ?></td>
                            <td><?= e($row['sumber_data'] ?? '-') ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn-icon-action" title="Edit"
                                            onclick="openEditSolar(<?= (int) $row['id_solar'] ?>, '<?= e(substr($row['periode'], 0, 7)) ?>', '<?= e(addslashes((string) $row['jenis_bbm'])) ?>', '<?= e($row['harga']) ?>', '<?= e(addslashes((string) ($row['sumber_data'] ?? ''))) ?>')">
                                        <i data-lucide="pencil"></i>
                                    </button>
                                    <form method="POST" action="<?= e(url('/solar/' . $row['id_solar'] . '/delete')) ?>"
                                          data-confirm-delete="data harga <?= e($row['jenis_bbm']) ?> <?= e(format_periode_id($row['periode'])) ?>">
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
                       href="<?= e(url('/solar?' . http_build_query(['q' => $search, 'dari' => $fromRaw, 'sampai' => $toRaw, 'page' => $p]))) ?>">
                        <?= $p ?>
                    </a>
                <?php endfor; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-state-icon"><i data-lucide="fuel"></i></div>
            <h3>Belum Ada Data Harga Solar</h3>
            <p>Tambahkan harga bulanan BBM Solar dari PT Pertamina (Persero) atau impor file CSV.</p>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="<?= e(url('/solar')) ?>">
            <?= Csrf::field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Tambah Data Harga Solar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Periode (Bulan &amp; Tahun)</label>
                    <input type="month" name="periode" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jenis BBM</label>
                    <input type="text" name="jenis_bbm" class="form-control" value="<?= e($defaultType) ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga per Liter (Rp)</label>
                    <input type="number" step="0.01" min="1" name="harga" class="form-control" placeholder="Contoh: 6800" required>
                </div>
                <div class="mb-1">
                    <label class="form-label">Sumber Data</label>
                    <input type="text" name="sumber_data" class="form-control" value="PT Pertamina (Persero)">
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
                <h5 class="modal-title">Ubah Data Harga Solar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Periode (Bulan &amp; Tahun)</label>
                    <input type="month" name="periode" id="editPeriode" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jenis BBM</label>
                    <input type="text" name="jenis_bbm" id="editJenis" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Harga per Liter (Rp)</label>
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

<!-- Modal Import CSV -->
<div class="modal fade" id="importCsvModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="<?= e(url('/solar/import')) ?>" enctype="multipart/form-data">
            <?= Csrf::field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Impor CSV Harga Solar</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p style="font-size:13px;color:#CBD5E1;">Format kolom CSV:</p>
                <pre style="background:#0B0F19;border:1px solid #263244;border-radius:8px;padding:12px;font-size:12px;color:#A5B4FC;">periode,jenis_bbm,harga,sumber_data
2020-01,Solar,5150,PT Pertamina (Persero)
2022-09,Solar,6800,PT Pertamina (Persero)</pre>
                <div class="mb-1">
                    <label class="form-label">Pilih File CSV (.csv, maks. 5 MB)</label>
                    <input type="file" name="csv_file" class="form-control" accept=".csv" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary-dark" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Mulai Impor</button>
            </div>
        </form>
    </div>
</div>

<?php
$baseUrl = url('/solar');
$sLabels = json_encode(array_map(static fn ($r) => format_periode_short($r['periode']), $chartSeries), JSON_UNESCAPED_UNICODE);
$sValues = json_encode(array_map(static fn ($r) => (float) $r['harga'], $chartSeries));
$pageScripts = <<<HTML
<script>
function openEditSolar(id, periode, jenis, harga, sumber) {
    document.getElementById('editForm').action = '{$baseUrl}/' + id + '/update';
    document.getElementById('editPeriode').value = periode;
    document.getElementById('editJenis').value = jenis;
    document.getElementById('editHarga').value = harga;
    document.getElementById('editSumber').value = sumber;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
document.addEventListener('DOMContentLoaded', function () {
    const labels = {$sLabels};
    if (labels.length > 0 && document.getElementById('solarChart')) {
        SiPahangCharts.renderLine('solarChart', labels, [{
            label: 'Harga Solar (Rp/L)',
            data: {$sValues},
            borderColor: '#38BDF8',
            backgroundColor: 'rgba(56, 189, 248, 0.16)',
            fill: true,
            borderWidth: 2,
            tension: 0.1,
            pointRadius: 2.5,
        }], 'rupiah');
    }
});
</script>
HTML;
?>

