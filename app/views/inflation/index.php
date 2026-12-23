<div class="page-header">
    <div>
        <h2 class="page-title">Data Inflasi Provinsi Aceh</h2>
        <p class="page-subtitle">Variabel independen X1 — tingkat inflasi bulanan (Month-to-Month) bersumber dari BPS Provinsi Aceh.</p>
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
            <h3 class="card-panel-title"><i data-lucide="trending-up"></i> Grafik Inflasi Bulanan</h3>
            <p class="card-panel-desc">Maksimal 36 periode terakhir (satuan persen).</p>
        </div>
    </div>
    <div class="chart-box-sm"><canvas id="inflationChart"></canvas></div>
</div>
<?php endif; ?>

<div class="card-panel">
    <div class="table-toolbar">
        <form method="GET" action="<?= e(url('/inflasi')) ?>" class="filter-form">
            <div>
                <label class="form-label mb-1">Cari</label>
                <input type="text" name="q" value="<?= e($search) ?>" class="form-control input-sm-dark" placeholder="Periode / sumber">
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
            <a href="<?= e(url('/inflasi')) ?>" class="btn btn-secondary-dark">Reset</a>
        </form>
        <span style="font-size:12.5px;color:#94A3B8;">Total: <strong style="color:#F8FAFC;"><?= $total ?></strong> baris</span>
    </div>

    <?php if (!empty($items)): ?>
        <div class="table-responsive-dark">
            <table class="table-dark-custom">
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th class="text-end">Nilai Inflasi (%)</th>
                        <th>Sumber Data</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $row): ?>
                        <tr>
                            <td class="td-primary"><?= e(format_periode_id($row['periode'])) ?></td>
                            <td class="td-num <?= (float) $row['nilai_inflasi'] < 0 ? 'text-info' : 'text-warning' ?>">
                                <?= e(format_number_id($row['nilai_inflasi'], 4)) ?>%
                            </td>
                            <td><?= e($row['sumber_data'] ?? '-') ?></td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn-icon-action" title="Edit"
                                            onclick="openEditInflation(<?= (int) $row['id_inflasi'] ?>, '<?= e(substr($row['periode'], 0, 7)) ?>', '<?= e($row['nilai_inflasi']) ?>', '<?= e(addslashes((string) ($row['sumber_data'] ?? ''))) ?>')">
                                        <i data-lucide="pencil"></i>
                                    </button>
                                    <form method="POST" action="<?= e(url('/inflasi/' . $row['id_inflasi'] . '/delete')) ?>"
                                          data-confirm-delete="data inflasi <?= e(format_periode_id($row['periode'])) ?>">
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
                       href="<?= e(url('/inflasi?' . http_build_query(['q' => $search, 'dari' => $fromRaw, 'sampai' => $toRaw, 'page' => $p]))) ?>">
                        <?= $p ?>
                    </a>
                <?php endfor; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-state-icon"><i data-lucide="trending-up"></i></div>
            <h3>Belum Ada Data Inflasi</h3>
            <p>Tambahkan data inflasi bulanan Provinsi Aceh dari BPS atau impor menggunakan file CSV.</p>
        </div>
    <?php endif; ?>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="createModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form class="modal-content" method="POST" action="<?= e(url('/inflasi')) ?>">
            <?= Csrf::field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Tambah Data Inflasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Periode (Bulan &amp; Tahun)</label>
                    <input type="month" name="periode" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nilai Inflasi MoM (%)</label>
                    <input type="number" step="0.0001" name="nilai_inflasi" class="form-control" placeholder="Contoh: 0.25 atau -0.10" required>
                </div>
                <div class="mb-1">
                    <label class="form-label">Sumber Data</label>
                    <input type="text" name="sumber_data" class="form-control" value="BPS Provinsi Aceh">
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
                <h5 class="modal-title">Ubah Data Inflasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Periode (Bulan &amp; Tahun)</label>
                    <input type="month" name="periode" id="editPeriode" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nilai Inflasi MoM (%)</label>
                    <input type="number" step="0.0001" name="nilai_inflasi" id="editNilai" class="form-control" required>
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
        <form class="modal-content" method="POST" action="<?= e(url('/inflasi/import')) ?>" enctype="multipart/form-data">
            <?= Csrf::field() ?>
            <div class="modal-header">
                <h5 class="modal-title">Impor CSV Data Inflasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p style="font-size:13px;color:#CBD5E1;">Mendukung <strong>dua format CSV</strong> (delimiter <code>,</code> atau <code>;</code> terdeteksi otomatis):</p>
                <pre style="background:#0B0F19;border:1px solid #263244;border-radius:8px;padding:12px;font-size:11.5px;color:#A5B4FC;"># Format Standar
periode,nilai_inflasi,sumber_data
2020-01,0.66,BPS Provinsi Aceh

# Format Langsung BPS
bps_kode_provinsi;bps_nama_provinsi;tahun;bulan;tingkat_inflasi_bulanan;satuan
11;Aceh;2020;Januari;0.66;Persen</pre>
                <div class="mb-1">
                    <label class="form-label">Pilih File CSV (.csv, maks. 5 MB)</label>
                    <input type="file" name="csv_file" class="form-control" accept=".csv" required>
                </div>
                <span class="form-text-muted">Baris duplikat atau tidak valid akan dilewati otomatis.</span>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary-dark" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Mulai Impor</button>
            </div>
        </form>
    </div>
</div>

<?php
$baseUrl = url('/inflasi');
$infLabels = json_encode(array_map(static fn ($r) => format_periode_short($r['periode']), $chartSeries), JSON_UNESCAPED_UNICODE);
$infValues = json_encode(array_map(static fn ($r) => (float) $r['nilai_inflasi'], $chartSeries));
$pageScripts = <<<HTML
<script>
function openEditInflation(id, periode, nilai, sumber) {
    document.getElementById('editForm').action = '{$baseUrl}/' + id + '/update';
    document.getElementById('editPeriode').value = periode;
    document.getElementById('editNilai').value = nilai;
    document.getElementById('editSumber').value = sumber;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
document.addEventListener('DOMContentLoaded', function () {
    const labels = {$infLabels};
    if (labels.length > 0 && document.getElementById('inflationChart')) {
        SiPahangCharts.renderBar('inflationChart', labels, [{
            label: 'Inflasi MoM (%)',
            data: {$infValues},
            backgroundColor: 'rgba(245, 158, 11, 0.72)',
            borderColor: '#F59E0B',
            borderWidth: 1,
            borderRadius: 4,
        }], 'percent');
    }
});
</script>
HTML;
?>

