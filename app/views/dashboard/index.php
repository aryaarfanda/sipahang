<div class="page-header">
    <div>
        <h2 class="page-title">Dashboard Penelitian</h2>
        <p class="page-subtitle">Ringkasan data historis, indikator makro, dan riwayat analisis harga bahan pokok Provinsi Aceh.</p>
    </div>
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <span class="service-pill <?= $pythonOnline ? 'online' : 'offline' ?>">
            <span class="dot"></span>
            Python API: <?= $pythonOnline ? 'Aktif' : 'Offline' ?>
        </span>
        <a href="<?= e(url('/regresi')) ?>" class="btn btn-secondary-dark">
            <i data-lucide="chart-no-axes-combined"></i> Regresi
        </a>
        <a href="<?= e(url('/prediksi')) ?>" class="btn btn-primary">
            <i data-lucide="chart-line"></i> Prediksi Prophet
        </a>
    </div>
</div>

<!-- 4 Statistic Cards -->
<?php if (!empty($simulationCount)): ?>
<div class="callout-note warning mb-3">
    <i data-lucide="alert-triangle"></i>
    <div class="d-flex justify-content-between align-items-center w-100 flex-wrap gap-2">
        <div>
            <strong>Mode Uji Sementara:</strong> Sebanyak <strong><?= (int) $simulationCount ?> baris</strong> harga bahan pokok masih berlabel <code>[SIMULASI]</code> (bukan data penelitian aktual). Data inflasi BPS dan Biosolar Pertamina adalah data riil. Jangan gunakan hasil model sementara ini untuk laporan akhir skripsi sebelum diganti dengan ekspor PIHPS asli.
        </div>
        <a href="<?= e(url('/harga')) ?>" class="btn btn-secondary-dark py-1 px-3" style="font-size:12.5px;">Ganti / Impor PIHPS</a>
    </div>
</div>
<?php endif; ?>

<div class="stat-grid">
    <div class="stat-card">
        <div>
            <div class="stat-label">Total Komoditas</div>
            <div class="stat-value"><?= e($totalKomoditas) ?></div>
            <div class="stat-meta">Objek penelitian aktif</div>
        </div>
        <div class="stat-icon indigo"><i data-lucide="package"></i></div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Data Harga Historis</div>
            <div class="stat-value"><?= number_format($totalHarga, 0, ',', '.') ?></div>
            <div class="stat-meta">Baris di tb_harga_pokok</div>
        </div>
        <div class="stat-icon emerald"><i data-lucide="database"></i></div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Inflasi Aceh Terbaru</div>
            <div class="stat-value"><?= $latestInflasi ? e(format_number_id($latestInflasi['nilai_inflasi'], 2) . '%') : '-' ?></div>
            <div class="stat-meta">
                <?= $latestInflasi ? e(format_periode_short($latestInflasi['periode'])) . ' · ' . $totalInflasi . ' bln' : 'Belum ada data' ?>
            </div>
        </div>
        <div class="stat-icon amber"><i data-lucide="trending-up"></i></div>
    </div>

    <div class="stat-card">
        <div>
            <div class="stat-label">Harga Solar Terbaru</div>
            <div class="stat-value"><?= $latestSolar ? e(format_rupiah($latestSolar['harga'])) : '-' ?></div>
            <div class="stat-meta">
                <?= $latestSolar ? e(format_periode_short($latestSolar['periode'])) . ' · ' . $totalSolar . ' bln' : 'Belum ada data' ?>
            </div>
        </div>
        <div class="stat-icon sky"><i data-lucide="fuel"></i></div>
    </div>
</div>

<!-- 5 Commodity Latest Price Summary -->
<div class="commodity-strip">
    <?php foreach ($commodities as $c): ?>
        <div class="commodity-mini-card">
            <div class="commodity-mini-name">
                <span class="commodity-mini-dot" style="background-color:<?= e(commodity_color((int) $c['id_komoditas'])) ?>;"></span>
                <?= e($c['nama_komoditas']) ?>
            </div>
            <div class="commodity-mini-price"><?= $c['harga_terbaru'] !== null ? e(format_rupiah($c['harga_terbaru'])) : '-' ?></div>
            <div class="commodity-mini-meta">
                <?= $c['periode_terbaru'] ? e(format_periode_short($c['periode_terbaru'])) . ' / ' . e($c['satuan']) : 'Belum ada data harga' ?>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<!-- Main Price Chart & Latest Prediction -->
<div class="row g-3 mb-3">
    <div class="col-lg-8">
        <div class="card-panel h-100">
            <div class="card-panel-header">
                <div>
                    <h3 class="card-panel-title"><i data-lucide="chart-line"></i> Perkembangan Harga Komoditas</h3>
                    <p class="card-panel-desc">Maksimal 24 periode bulanan terakhir dari data aktual database.</p>
                </div>
                <form method="GET" action="<?= e(url('/dashboard')) ?>" class="d-flex gap-2">
                    <select name="komoditas" class="form-select input-sm-dark" style="min-width:190px;" onchange="this.form.submit()">
                        <option value="">Semua Komoditas</option>
                        <?php foreach ($commodities as $c): ?>
                            <option value="<?= (int) $c['id_komoditas'] ?>" <?= $selectedCommodity === (int) $c['id_komoditas'] ? 'selected' : '' ?>>
                                <?= e($c['nama_komoditas']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </form>
            </div>

            <?php if (!empty($priceChart['labels'])): ?>
                <div class="chart-box">
                    <canvas id="dashboardPriceChart"></canvas>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon"><i data-lucide="line-chart"></i></div>
                    <h3>Belum Ada Data Harga Historis</h3>
                    <p>Tambahkan data harga komoditas secara manual atau melalui impor CSV untuk menampilkan grafik perkembangan harga.</p>
                    <a href="<?= e(url('/harga')) ?>" class="btn btn-primary"><i data-lucide="plus"></i> Kelola Harga Bahan Pokok</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card-panel h-100 d-flex flex-column">
            <div class="card-panel-header">
                <div>
                    <h3 class="card-panel-title"><i data-lucide="sparkles"></i> Prediksi Terakhir</h3>
                    <p class="card-panel-desc">Ringkasan model Prophet terbaru yang berhasil.</p>
                </div>
            </div>

            <?php if ($latestPrediction): ?>
                <div class="mb-3">
                    <div style="font-size:15px;font-weight:600;color:#F8FAFC;"><?= e($latestPrediction['nama_komoditas']) ?></div>
                    <div style="font-size:12px;color:#94A3B8;">
                        Diproses <?= e(format_datetime_id($latestPrediction['run_at'])) ?> · <?= (int) $latestPrediction['forecast_period'] ?> bulan ke depan
                    </div>
                </div>
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <div class="kpi-metric-box">
                            <div class="kpi-metric-label">MAPE</div>
                            <div class="kpi-metric-value" style="font-size:17px;">
                                <?= $latestPrediction['mape'] !== null ? e(format_number_id($latestPrediction['mape'], 2) . '%') : '-' ?>
                            </div>
                            <div class="kpi-metric-sub"><?= e($latestPrediction['kategori_akurasi'] ?? '-') ?></div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="kpi-metric-box">
                            <div class="kpi-metric-label">MAE</div>
                            <div class="kpi-metric-value" style="font-size:17px;"><?= e(format_rupiah($latestPrediction['mae'])) ?></div>
                            <div class="kpi-metric-sub">RMSE: <?= e(format_rupiah($latestPrediction['rmse'])) ?></div>
                        </div>
                    </div>
                </div>
                <?php if (!empty($latestPrediction['forecasts'])): ?>
                    <div class="table-responsive-dark mb-3">
                        <table class="table-dark-custom">
                            <thead>
                                <tr>
                                    <th>Periode</th>
                                    <th class="text-end">Estimasi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach (array_slice($latestPrediction['forecasts'], 0, 4) as $fc): ?>
                                    <tr>
                                        <td><?= e(format_periode_short($fc['periode'])) ?></td>
                                        <td class="td-num td-primary"><?= e(format_rupiah($fc['harga_prediksi'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                <div class="mt-auto">
                    <a href="<?= e(url('/prediksi/hasil/' . $latestPrediction['id_run'])) ?>" class="btn btn-secondary-dark w-100 justify-content-center">
                        Lihat Detail Prediksi <i data-lucide="arrow-right"></i>
                    </a>
                </div>
            <?php else: ?>
                <div class="empty-state my-auto">
                    <div class="empty-state-icon"><i data-lucide="chart-line"></i></div>
                    <h3>Belum Ada Prediksi</h3>
                    <p>Jalankan prediksi Prophet setelah data harga historis tersedia (min. 24 bulan).</p>
                    <a href="<?= e(url('/prediksi')) ?>" class="btn btn-secondary-dark">Buka Prediksi</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Inflation & Solar mini charts -->
<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="card-panel h-100">
            <div class="card-panel-header">
                <div>
                    <h3 class="card-panel-title"><i data-lucide="trending-up"></i> Inflasi Bulanan Provinsi Aceh</h3>
                    <p class="card-panel-desc">18 periode terakhir (Month-to-Month).</p>
                </div>
            </div>
            <?php if (!empty($inflationSeries)): ?>
                <div class="chart-box-sm"><canvas id="dashboardInflationChart"></canvas></div>
            <?php else: ?>
                <div class="empty-state py-4"><p class="mb-0">Belum ada data inflasi tersimpan.</p></div>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card-panel h-100">
            <div class="card-panel-header">
                <div>
                    <h3 class="card-panel-title"><i data-lucide="fuel"></i> Harga BBM Solar</h3>
                    <p class="card-panel-desc">18 periode terakhir (Rupiah per liter).</p>
                </div>
            </div>
            <?php if (!empty($solarSeries)): ?>
                <div class="chart-box-sm"><canvas id="dashboardSolarChart"></canvas></div>
            <?php else: ?>
                <div class="empty-state py-4"><p class="mb-0">Belum ada data harga Solar tersimpan.</p></div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Recent Analysis Runs -->
<div class="card-panel">
    <div class="card-panel-header">
        <div>
            <h3 class="card-panel-title"><i data-lucide="history"></i> Aktivitas Analisis &amp; Prediksi Terbaru</h3>
            <p class="card-panel-desc">6 proses terakhir yang tercatat di database.</p>
        </div>
        <a href="<?= e(url('/riwayat')) ?>" class="btn btn-secondary-dark">Lihat Semua</a>
    </div>

    <?php if (!empty($recentRuns)): ?>
        <div class="table-responsive-dark">
            <table class="table-dark-custom">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Komoditas</th>
                        <th>Metode</th>
                        <th>Rentang Data</th>
                        <th>Waktu Proses</th>
                        <th>Status</th>
                        <th class="text-end">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentRuns as $run): ?>
                        <?php $detailUrl = $run['jenis_analisis'] === 'prophet' ? url('/prediksi/hasil/' . $run['id_run']) : url('/regresi/hasil/' . $run['id_run']); ?>
                        <tr>
                            <td>#<?= (int) $run['id_run'] ?></td>
                            <td class="td-primary"><?= e($run['nama_komoditas']) ?></td>
                            <td>
                                <?php if ($run['jenis_analisis'] === 'prophet'): ?>
                                    <span class="badge-status badge-primary">Prophet</span>
                                <?php else: ?>
                                    <span class="badge-status badge-info">Regresi</span>
                                <?php endif; ?>
                            </td>
                            <td><?= e(format_periode_short($run['periode_mulai'])) ?> – <?= e(format_periode_short($run['periode_akhir'])) ?></td>
                            <td><?= e(format_datetime_id($run['created_at'])) ?></td>
                            <td><?= status_badge_html((string) $run['status']) ?></td>
                            <td class="text-end">
                                <a href="<?= e($detailUrl) ?>" class="btn-icon-action" title="Lihat Detail">
                                    <i data-lucide="eye"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state py-4">
            <p class="mb-0">Belum ada riwayat analisis regresi atau prediksi Prophet.</p>
        </div>
    <?php endif; ?>
</div>

<?php
$chartLabels = json_encode($priceChart['labels'] ?? [], JSON_UNESCAPED_UNICODE);
$chartDatasets = json_encode(array_map(static function (array $ds): array {
    return [
        'label' => $ds['label'],
        'data' => $ds['data'],
        'borderColor' => $ds['borderColor'],
        'backgroundColor' => $ds['backgroundColor'],
        'borderWidth' => 2,
        'tension' => 0.25,
        'pointRadius' => 2.5,
        'spanGaps' => true,
    ];
}, $priceChart['datasets'] ?? []), JSON_UNESCAPED_UNICODE);

$infLabels = json_encode(array_map(static fn ($r) => format_periode_short($r['periode']), $inflationSeries), JSON_UNESCAPED_UNICODE);
$infValues = json_encode(array_map(static fn ($r) => (float) $r['nilai_inflasi'], $inflationSeries));

$solLabels = json_encode(array_map(static fn ($r) => format_periode_short($r['periode']), $solarSeries), JSON_UNESCAPED_UNICODE);
$solValues = json_encode(array_map(static fn ($r) => (float) $r['harga'], $solarSeries));

$pageScripts = <<<HTML
<script>
document.addEventListener('DOMContentLoaded', function () {
    const pLabels = {$chartLabels};
    if (pLabels.length > 0) {
        SiPahangCharts.renderLine('dashboardPriceChart', pLabels, {$chartDatasets}, 'rupiah');
    }
    const iLabels = {$infLabels};
    if (iLabels.length > 0) {
        SiPahangCharts.renderBar('dashboardInflationChart', iLabels, [{
            label: 'Inflasi MoM (%)',
            data: {$infValues},
            backgroundColor: 'rgba(245, 158, 11, 0.72)',
            borderColor: '#F59E0B',
            borderWidth: 1,
            borderRadius: 4,
        }], 'percent');
    }
    const sLabels = {$solLabels};
    if (sLabels.length > 0) {
        SiPahangCharts.renderLine('dashboardSolarChart', sLabels, [{
            label: 'Harga Solar (Rp/L)',
            data: {$solValues},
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

