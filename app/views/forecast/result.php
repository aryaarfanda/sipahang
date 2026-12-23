<div class="page-header">
    <div>
        <h2 class="page-title">Hasil Prediksi Prophet — <?= e($run['nama_komoditas']) ?></h2>
        <p class="page-subtitle">
            Run #<?= (int) $run['id_run'] ?> · <?= (int) $run['jumlah_observasi'] ?> bulan historis · Horizon <?= (int) ($summary['forecast_period'] ?? 0) ?> bulan · Diproses <?= e(format_datetime_id($run['created_at'])) ?>
        </p>
    </div>
    <div class="d-flex gap-2">
        <?= status_badge_html((string) $run['status']) ?>
        <a href="<?= e(url('/prediksi')) ?>" class="btn btn-secondary-dark"><i data-lucide="arrow-left"></i> Kembali</a>
    </div>
</div>

<?php if ($run['status'] !== 'success' || !$summary): ?>
    <div class="callout-note warning">
        <i data-lucide="alert-triangle"></i>
        <div>
            <strong>Proses prediksi gagal atau belum selesai.</strong>
            <div class="mt-1"><?= e($run['pesan_error'] ?? 'Tidak ada detail prediksi yang tersimpan.') ?></div>
        </div>
    </div>
<?php else: ?>
    <!-- Evaluation Metrics -->
    <div class="kpi-metric-grid mb-3">
        <div class="kpi-metric-box">
            <div class="kpi-metric-label">MAE (Mean Absolute Error)</div>
            <div class="kpi-metric-value"><?= e(format_rupiah($summary['mae'])) ?></div>
            <div class="kpi-metric-sub">Rata-rata selisih absolut pada data testing</div>
        </div>
        <div class="kpi-metric-box">
            <div class="kpi-metric-label">RMSE (Root Mean Squared Error)</div>
            <div class="kpi-metric-value"><?= e(format_rupiah($summary['rmse'])) ?></div>
            <div class="kpi-metric-sub">Data uji: <?= e(format_periode_short($summary['testing_start'])) ?> – <?= e(format_periode_short($summary['testing_end'])) ?></div>
        </div>
        <div class="kpi-metric-box">
            <div class="kpi-metric-label">MAPE (Mean Absolute Percentage Error)</div>
            <div class="kpi-metric-value">
                <?= $summary['mape'] !== null ? e(format_number_id($summary['mape'], 2) . '%') : '-' ?>
            </div>
            <div class="kpi-metric-sub">
                Kategori akurasi: <strong style="color:#6EE7B7;"><?= e($summary['kategori_akurasi'] ?? '-') ?></strong>
            </div>
        </div>
    </div>

    <!-- Main Chart: Aktual + Testing Prediction + Forecast + Confidence Band -->
    <div class="card-panel mb-3">
        <div class="card-panel-header">
            <div>
                <h3 class="card-panel-title"><i data-lucide="chart-line"></i> Grafik Harga Aktual &amp; Prediksi Prophet</h3>
                <p class="card-panel-desc">Menampilkan deret historis, prediksi periode testing, dan estimasi <?= (int) $summary['forecast_period'] ?> bulan mendatang beserta rentang ketidakpastian 95%.</p>
            </div>
        </div>
        <div class="chart-box"><canvas id="prophetMainChart"></canvas></div>
    </div>

    <!-- Forecast Table -->
    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="card-panel h-100">
                <div class="card-panel-header">
                    <h3 class="card-panel-title"><i data-lucide="calendar-clock"></i> Tabel Prediksi Mendatang</h3>
                </div>
                <div class="table-responsive-dark">
                    <table class="table-dark-custom">
                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th class="text-end">Estimasi Harga</th>
                                <th class="text-end">Batas Bawah</th>
                                <th class="text-end">Batas Atas</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($forecastRows as $fc): ?>
                                <tr>
                                    <td class="td-primary"><?= e(format_periode_id($fc['periode'])) ?></td>
                                    <td class="td-num td-primary"><?= e(format_rupiah($fc['harga_prediksi'])) ?></td>
                                    <td class="td-num"><?= e(format_rupiah($fc['batas_bawah'])) ?></td>
                                    <td class="td-num"><?= e(format_rupiah($fc['batas_atas'])) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card-panel h-100">
                <div class="card-panel-header">
                    <h3 class="card-panel-title"><i data-lucide="check-square"></i> Evaluasi Data Testing</h3>
                </div>
                <div class="table-responsive-dark">
                    <table class="table-dark-custom">
                        <thead>
                            <tr>
                                <th>Periode</th>
                                <th class="text-end">Aktual</th>
                                <th class="text-end">Prediksi</th>
                                <th class="text-end">Selisih</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($testingRows as $t): ?>
                                <?php $diff = (float) $t['harga_prediksi'] - (float) $t['harga_aktual']; ?>
                                <tr>
                                    <td><?= e(format_periode_short($t['periode'])) ?></td>
                                    <td class="td-num td-primary"><?= e(format_rupiah($t['harga_aktual'])) ?></td>
                                    <td class="td-num"><?= e(format_rupiah($t['harga_prediksi'])) ?></td>
                                    <td class="td-num" style="color:<?= abs($diff) > 0 ? '#FCD34D' : '#6EE7B7' ?>;">
                                        <?= ($diff >= 0 ? '+' : '') . e(format_rupiah($diff)) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Trend Component Chart -->
    <div class="card-panel mb-3">
        <div class="card-panel-header">
            <h3 class="card-panel-title"><i data-lucide="trending-up"></i> Komponen Tren &amp; Musiman Prophet</h3>
            <p class="card-panel-desc">Dihitung dari hasil dekomposisi model pada periode testing dan prediksi mendatang.</p>
        </div>
        <div class="chart-box-sm"><canvas id="prophetTrendChart"></canvas></div>
    </div>

    <!-- Interpretation -->
    <div class="card-panel">
        <div class="card-panel-header">
            <h3 class="card-panel-title"><i data-lucide="file-text"></i> Interpretasi Tingkat Akurasi &amp; Prediksi</h3>
            <span style="font-size:12px;color:#94A3B8;">Hash Dataset: <code><?= e(substr((string) $run['dataset_hash'], 0, 12)) ?>…</code></span>
        </div>
        <p style="margin:0;color:#CBD5E1;line-height:1.7;"><?= e($summary['interpretasi'] ?? '') ?></p>
    </div>

    <?php
    // Assemble unified chronological timeline
    $allLabels = [];
    $actualArr = [];
    $testPredArr = [];
    $futurePredArr = [];
    $lowerArr = [];
    $upperArr = [];

    $testMap = [];
    foreach ($testingRows as $t) {
        $testMap[$t['periode']] = $t;
    }

    foreach ($snapshot as $s) {
        $p = $s['periode'];
        $allLabels[] = format_periode_short($p);
        $actualArr[] = (float) $s['harga_aktual'];
        $testPredArr[] = isset($testMap[$p]) ? (float) $testMap[$p]['harga_prediksi'] : null;
        $futurePredArr[] = null;
        $lowerArr[] = null;
        $upperArr[] = null;
    }

    foreach ($forecastRows as $fc) {
        $allLabels[] = format_periode_short($fc['periode']);
        $actualArr[] = null;
        $testPredArr[] = null;
        $futurePredArr[] = (float) $fc['harga_prediksi'];
        $lowerArr[] = (float) $fc['batas_bawah'];
        $upperArr[] = (float) $fc['batas_atas'];
    }

    // Trend series (testing + forecast)
    $compLabels = [];
    $trendArr = [];
    $seasonArr = [];
    foreach (array_merge($testingRows, $forecastRows) as $item) {
        $compLabels[] = format_periode_short($item['periode']);
        $trendArr[] = $item['trend'] !== null ? (float) $item['trend'] : null;
        $seasonArr[] = $item['musiman'] !== null ? (float) $item['musiman'] : null;
    }

    $jLabels = json_encode($allLabels, JSON_UNESCAPED_UNICODE);
    $jActual = json_encode($actualArr);
    $jTestPred = json_encode($testPredArr);
    $jFuturePred = json_encode($futurePredArr);
    $jLower = json_encode($lowerArr);
    $jUpper = json_encode($upperArr);

    $jCompLabels = json_encode($compLabels, JSON_UNESCAPED_UNICODE);
    $jTrend = json_encode($trendArr);
    $jSeason = json_encode($seasonArr);

    $pageScripts = <<<HTML
<script>
document.addEventListener('DOMContentLoaded', function () {
    SiPahangCharts.renderLine('prophetMainChart', {$jLabels}, [
        {
            label: 'Harga Aktual',
            data: {$jActual},
            borderColor: '#10B981',
            backgroundColor: '#10B981',
            borderWidth: 2,
            tension: 0.2,
            pointRadius: 2,
        },
        {
            label: 'Prediksi Testing',
            data: {$jTestPred},
            borderColor: '#F59E0B',
            backgroundColor: '#F59E0B',
            borderDash: [4, 4],
            borderWidth: 2,
            tension: 0.2,
            pointRadius: 2.5,
        },
        {
            label: 'Prediksi Mendatang',
            data: {$jFuturePred},
            borderColor: '#6366F1',
            backgroundColor: '#6366F1',
            borderWidth: 2.5,
            tension: 0.2,
            pointRadius: 3,
        },
        {
            label: 'Batas Atas (95%)',
            data: {$jUpper},
            borderColor: 'rgba(139, 92, 246, 0.35)',
            backgroundColor: 'rgba(139, 92, 246, 0.12)',
            fill: '+1',
            borderWidth: 1,
            pointRadius: 0,
        },
        {
            label: 'Batas Bawah (95%)',
            data: {$jLower},
            borderColor: 'rgba(139, 92, 246, 0.35)',
            borderWidth: 1,
            pointRadius: 0,
        }
    ], 'rupiah');

    SiPahangCharts.renderLine('prophetTrendChart', {$jCompLabels}, [
        {
            label: 'Tren Prophet',
            data: {$jTrend},
            borderColor: '#38BDF8',
            backgroundColor: '#38BDF8',
            borderWidth: 2,
            tension: 0.2,
            pointRadius: 2,
        },
        {
            label: 'Komponen Musiman Tahunan',
            data: {$jSeason},
            borderColor: '#F43F5E',
            backgroundColor: '#F43F5E',
            borderWidth: 2,
            tension: 0.2,
            pointRadius: 2,
        }
    ], 'rupiah');
});
</script>
HTML;
    ?>
<?php endif; ?>

