<div class="page-header">
    <div>
        <h2 class="page-title">Pratinjau Impor Harga Bahan Pokok</h2>
        <p class="page-subtitle">
            File: <strong><?= e($preview['source_name']) ?></strong> · Format terdeteksi: <?= e($preview['format']) ?> · Agregasi: <?= $preview['aggregation'] === 'last' ? 'Harga Akhir Periode' : 'Rata-rata Bulanan' ?>
        </p>
    </div>
    <a href="<?= e(url('/harga')) ?>" class="btn btn-secondary-dark"><i data-lucide="arrow-left"></i> Batal &amp; Kembali</a>
</div>

<div class="kpi-metric-grid mb-3">
    <div class="kpi-metric-box">
        <div class="kpi-metric-label">Total Baris Terbaca</div>
        <div class="kpi-metric-value"><?= (int) $preview['counts']['total'] ?></div>
        <div class="kpi-metric-sub">Kombinasi komoditas &amp; periode</div>
    </div>
    <div class="kpi-metric-box">
        <div class="kpi-metric-label">Data Baru</div>
        <div class="kpi-metric-value" style="color:#6EE7B7;"><?= (int) $preview['counts']['baru'] ?></div>
        <div class="kpi-metric-sub">Belum ada di database</div>
    </div>
    <div class="kpi-metric-box">
        <div class="kpi-metric-label">Sudah Ada (Duplikat)</div>
        <div class="kpi-metric-value" style="color:#FCD34D;"><?= (int) $preview['counts']['timpa'] ?></div>
        <div class="kpi-metric-sub">Pilih timpa atau lewati di bawah</div>
    </div>
</div>

<?php if (!empty($preview['warnings'])): ?>
<div class="callout-note warning mb-3">
    <i data-lucide="alert-triangle"></i>
    <div>
        <strong>Peringatan Data:</strong>
        <ul class="mb-0 mt-1 ps-3">
            <?php foreach ($preview['warnings'] as $w): ?>
                <li><?= e($w) ?></li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>
<?php endif; ?>

<form method="POST" action="<?= e(url('/harga/import/confirm')) ?>" class="card-panel mb-3">
    <?= Csrf::field() ?>
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
        <div class="d-flex flex-column gap-2">
            <label class="form-check" style="cursor:pointer;">
                <input class="form-check-input" type="checkbox" name="overwrite_existing" value="1" checked>
                <span class="form-check-label" style="font-size:13.5px;color:#CBD5E1;">
                    Perbarui (timpa) baris jika komoditas &amp; periode sudah ada di database
                </span>
            </label>
            <?php if (!empty($simulationCount)): ?>
            <label class="form-check" style="cursor:pointer;">
                <input class="form-check-input" type="checkbox" name="clear_simulation" value="1" checked>
                <span class="form-check-label" style="font-size:13.5px;color:#FCD34D;">
                    Hapus seluruh <?= (int) $simulationCount ?> baris harga <code>[SIMULASI]</code> sebelum menyimpan data ini
                </span>
            </label>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary">
            <i data-lucide="check-circle-2"></i> Konfirmasi &amp; Simpan ke Database
        </button>
    </div>

    <div class="table-responsive-dark">
        <table class="table-dark-custom">
            <thead>
                <tr>
                    <th>Periode</th>
                    <th>Komoditas (Sistem)</th>
                    <th>Nama di File</th>
                    <th class="text-end">Harga Agregasi</th>
                    <th>Catatan</th>
                    <th>Status DB</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($preview['items'] as $it): ?>
                    <tr>
                        <td class="td-primary"><?= e(format_periode_id($it['periode'])) ?></td>
                        <td class="td-primary">
                            <span class="commodity-mini-dot" style="background-color:<?= e(commodity_color((int) $it['id_komoditas'])) ?>;"></span>
                            <?= e($it['nama_komoditas']) ?>
                        </td>
                        <td style="font-size:12px;color:#94A3B8;"><?= e($it['nama_sumber']) ?></td>
                        <td class="td-num td-primary"><?= e(format_rupiah($it['harga'])) ?></td>
                        <td style="font-size:12px;color:#94A3B8;"><?= e($it['catatan']) ?></td>
                        <td>
                            <?php if ($it['status'] === 'baru'): ?>
                                <span class="badge-status badge-success">Baru</span>
                            <?php else: ?>
                                <span class="badge-status badge-warning">Ada di DB</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</form>

<?php if (!empty($preview['unmatched_commodities'])): ?>
<div class="card-panel">
    <div class="card-panel-header">
        <h3 class="card-panel-title"><i data-lucide="filter-x"></i> Baris yang Diabaikan (<?= count($preview['unmatched_commodities']) ?>)</h3>
        <span style="font-size:12px;color:#94A3B8;">Bukan bagian dari 5 komoditas penelitian</span>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <?php foreach ($preview['unmatched_commodities'] as $u): ?>
            <span class="badge-status badge-muted"><?= e($u) ?></span>
        <?php endforeach; ?>
    </div>
</div>
<?php endif; ?>

