<div class="page-header">
    <div>
        <h2 class="page-title">Hasil Regresi — <?= e($run['nama_komoditas']) ?></h2>
        <p class="page-subtitle">
            Run #<?= (int) $run['id_run'] ?> · <?= (int) $run['jumlah_observasi'] ?> observasi (<?= e(format_periode_id($run['periode_mulai'])) ?> s.d. <?= e(format_periode_id($run['periode_akhir'])) ?>) · Diproses <?= e(format_datetime_id($run['created_at'])) ?>
        </p>
    </div>
    <div class="d-flex gap-2">
        <?= status_badge_html((string) $run['status']) ?>
        <a href="<?= e(url('/regresi')) ?>" class="btn btn-secondary-dark"><i data-lucide="arrow-left"></i> Kembali</a>
    </div>
</div>

<?php if ($run['status'] !== 'success' || !$result): ?>
    <div class="callout-note warning">
        <i data-lucide="alert-triangle"></i>
        <div>
            <strong>Proses analisis gagal atau belum selesai.</strong>
            <div class="mt-1"><?= e($run['pesan_error'] ?? 'Tidak ada detail hasil yang tersimpan.') ?></div>
        </div>
    </div>
<?php else: ?>
    <?php
        $diag = $result['diagnostics'] ?? [];
        $alpha = (float) ($diag['alpha'] ?? ($run['parameter']['alpha'] ?? 0.05));
        $b0 = (float) $result['konstanta'];
        $b1 = (float) $result['koefisien_inflasi'];
        $b2 = (float) $result['koefisien_solar'];
        $sign1 = $b1 >= 0 ? ' + ' : ' − ';
        $sign2 = $b2 >= 0 ? ' + ' : ' − ';
        $eq = 'Y = ' . format_number_id($b0, 4)
            . $sign1 . format_number_id(abs($b1), 4) . '·X₁'
            . $sign2 . format_number_id(abs($b2), 4) . '·X₂ + e';
        $dropped = (int) ($run['parameter']['dropped_unmatched_periods'] ?? 0);
    ?>

    <?php if ($dropped > 0): ?>
        <div class="callout-note warning mb-3">
            <i data-lucide="alert-triangle"></i>
            <div>Terdapat <strong><?= $dropped ?> periode</strong> harga komoditas yang tidak memiliki pasangan lengkap di data Inflasi atau Solar sehingga tidak diikutsertakan dalam model.</div>
        </div>
    <?php endif; ?>

    <!-- Equation -->
    <div class="card-panel mb-3">
        <div class="card-panel-header">
            <h3 class="card-panel-title"><i data-lucide="sigma"></i> Persamaan Regresi Linier Berganda</h3>
            <span style="font-size:12px;color:#94A3B8;">Taraf signifikansi α = <?= e(number_format($alpha, 2)) ?> · Hash Dataset: <code><?= e(substr((string) $run['dataset_hash'], 0, 12)) ?>…</code></span>
        </div>
        <div class="equation-box"><?= e($eq) ?></div>
    </div>

    <!-- Summary KPIs -->
    <div class="kpi-metric-grid mb-3">
        <div class="kpi-metric-box">
            <div class="kpi-metric-label">Koefisien Determinasi (R²)</div>
            <div class="kpi-metric-value"><?= e(format_number_id($result['nilai_r2'], 4)) ?></div>
            <div class="kpi-metric-sub">Adjusted R²: <?= e(format_number_id($result['adjusted_r2'], 4)) ?></div>
        </div>
        <div class="kpi-metric-box">
            <div class="kpi-metric-label">Uji F (Simultan)</div>
            <div class="kpi-metric-value"><?= e(format_number_id($result['nilai_f'], 4)) ?></div>
            <div class="kpi-metric-sub">
                p-value = <?= e(format_number_id($result['p_value_f'], 6)) ?>
                (<?= (float) $result['p_value_f'] < $alpha ? 'Signifikan' : 'Tidak signifikan' ?>)
            </div>
        </div>
        <div class="kpi-metric-box">
            <div class="kpi-metric-label">Jumlah Observasi (n)</div>
            <div class="kpi-metric-value"><?= (int) $run['jumlah_observasi'] ?></div>
            <div class="kpi-metric-sub">BBM: <?= e($run['parameter']['jenis_bbm'] ?? 'Solar') ?></div>
        </div>
    </div>

    <!-- Coefficients Table -->
    <div class="card-panel mb-3">
        <div class="card-panel-header">
            <h3 class="card-panel-title"><i data-lucide="table-2"></i> Koefisien Regresi &amp; Uji t (Parsial)</h3>
        </div>
        <div class="table-responsive-dark">
            <table class="table-dark-custom">
                <thead>
                    <tr>
                        <th>Variabel</th>
                        <th class="text-end">Koefisien</th>
                        <th class="text-end">Std. Error</th>
                        <th class="text-end">t-Statistik</th>
                        <th class="text-end">p-Value</th>
                        <th>Keputusan (α = <?= e(number_format($alpha, 2)) ?>)</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="td-primary">Konstanta (a)</td>
                        <td class="td-num"><?= e(format_number_id($b0, 4)) ?></td>
                        <td class="td-num"><?= e(format_number_id($diag['standard_errors']['const'] ?? null, 4)) ?></td>
                        <td class="td-num"><?= e(format_number_id($diag['t_const'] ?? null, 4)) ?></td>
                        <td class="td-num"><?= e(format_number_id($diag['p_const'] ?? null, 6)) ?></td>
                        <td><?= (isset($diag['p_const']) && $diag['p_const'] < $alpha) ? '<span class="badge-status badge-success">Signifikan</span>' : '<span class="badge-status badge-muted">Tidak Signifikan</span>' ?></td>
                    </tr>
                    <tr>
                        <td class="td-primary">X1 — Inflasi Provinsi Aceh</td>
                        <td class="td-num"><?= e(format_number_id($b1, 4)) ?></td>
                        <td class="td-num"><?= e(format_number_id($diag['standard_errors']['inflasi'] ?? null, 4)) ?></td>
                        <td class="td-num"><?= e(format_number_id($result['nilai_t_inflasi'], 4)) ?></td>
                        <td class="td-num"><?= e(format_number_id($result['p_value_inflasi'], 6)) ?></td>
                        <td><?= (float) $result['p_value_inflasi'] < $alpha ? '<span class="badge-status badge-success">Signifikan</span>' : '<span class="badge-status badge-muted">Tidak Signifikan</span>' ?></td>
                    </tr>
                    <tr>
                        <td class="td-primary">X2 — Harga BBM Solar</td>
                        <td class="td-num"><?= e(format_number_id($b2, 6)) ?></td>
                        <td class="td-num"><?= e(format_number_id($diag['standard_errors']['solar'] ?? null, 6)) ?></td>
                        <td class="td-num"><?= e(format_number_id($result['nilai_t_solar'], 4)) ?></td>
                        <td class="td-num"><?= e(format_number_id($result['p_value_solar'], 6)) ?></td>
                        <td><?= (float) $result['p_value_solar'] < $alpha ? '<span class="badge-status badge-success">Signifikan</span>' : '<span class="badge-status badge-muted">Tidak Signifikan</span>' ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Classical Assumption Tests -->
    <div class="card-panel mb-3">
        <div class="card-panel-header">
            <h3 class="card-panel-title"><i data-lucide="shield-check"></i> Pengujian Asumsi Klasik</h3>
        </div>
        <div class="row g-3">
            <?php
                $norm = $diag['normalitas'] ?? [];
                $mc = $diag['multikolinearitas'] ?? [];
                $het = $diag['heteroskedastisitas'] ?? [];
                $ac = $diag['autokorelasi'] ?? [];
            ?>
            <div class="col-md-6">
                <div class="kpi-metric-box h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong style="font-size:13.5px;">1. Uji Normalitas Residual</strong>
                        <?= !empty($norm['lolos']) ? '<span class="badge-status badge-success">Lolos</span>' : '<span class="badge-status badge-warning">Perhatian</span>' ?>
                    </div>
                    <div style="font-size:12.5px;color:#CBD5E1;">
                        Shapiro-Wilk: <?= e(format_number_id($norm['shapiro_stat'] ?? null, 4)) ?> (p = <?= e(format_number_id($norm['shapiro_p'] ?? null, 6)) ?>)<br>
                        Jarque-Bera: <?= e(format_number_id($norm['jb_stat'] ?? null, 4)) ?> (p = <?= e(format_number_id($norm['jb_p'] ?? null, 6)) ?>)
                    </div>
                    <div class="kpi-metric-sub mt-2"><?= e($norm['kesimpulan'] ?? '-') ?></div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="kpi-metric-box h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong style="font-size:13.5px;">2. Uji Multikolinearitas (VIF)</strong>
                        <?= !empty($mc['lolos']) ? '<span class="badge-status badge-success">Lolos</span>' : '<span class="badge-status badge-warning">Perhatian</span>' ?>
                    </div>
                    <div style="font-size:12.5px;color:#CBD5E1;">
                        VIF Inflasi (X1): <?= e(format_number_id($mc['vif_inflasi'] ?? null, 4)) ?> (Tolerance: <?= e(format_number_id($mc['tolerance_inflasi'] ?? null, 4)) ?>)<br>
                        VIF Solar (X2): <?= e(format_number_id($mc['vif_solar'] ?? null, 4)) ?> (Tolerance: <?= e(format_number_id($mc['tolerance_solar'] ?? null, 4)) ?>)
                    </div>
                    <div class="kpi-metric-sub mt-2"><?= e($mc['kesimpulan'] ?? '-') ?></div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="kpi-metric-box h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong style="font-size:13.5px;">3. Uji Heteroskedastisitas (Breusch-Pagan)</strong>
                        <?= !empty($het['lolos']) ? '<span class="badge-status badge-success">Lolos</span>' : '<span class="badge-status badge-warning">Perhatian</span>' ?>
                    </div>
                    <div style="font-size:12.5px;color:#CBD5E1;">
                        LM Stat: <?= e(format_number_id($het['lm_stat'] ?? null, 4)) ?> (p = <?= e(format_number_id($het['lm_p'] ?? null, 6)) ?>)<br>
                        F Stat: <?= e(format_number_id($het['f_stat'] ?? null, 4)) ?> (p = <?= e(format_number_id($het['f_p'] ?? null, 6)) ?>)
                    </div>
                    <div class="kpi-metric-sub mt-2"><?= e($het['kesimpulan'] ?? '-') ?></div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="kpi-metric-box h-100">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <strong style="font-size:13.5px;">4. Uji Autokorelasi (Durbin-Watson)</strong>
                        <span class="badge-status badge-info">DW: <?= e(format_number_id($ac['stat'] ?? null, 4)) ?></span>
                    </div>
                    <div style="font-size:12.5px;color:#CBD5E1;"><?= e($ac['status'] ?? '-') ?></div>
                    <div class="kpi-metric-sub mt-2"><?= e($ac['catatan'] ?? '-') ?></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart Aktual vs Estimasi Regresi -->
    <?php if (!empty($diag['chart_series'])): ?>
    <div class="card-panel mb-3">
        <div class="card-panel-header">
            <h3 class="card-panel-title"><i data-lucide="activity"></i> Perbandingan Harga Aktual vs Nilai Estimasi Regresi</h3>
        </div>
        <div class="chart-box"><canvas id="regressionFitChart"></canvas></div>
    </div>
    <?php endif; ?>

    <!-- Narrative Interpretation -->
    <div class="card-panel mb-3">
        <div class="card-panel-header">
            <h3 class="card-panel-title"><i data-lucide="file-text"></i> Interpretasi Hasil Analisis</h3>
        </div>
        <p style="margin:0;color:#CBD5E1;line-height:1.7;"><?= e($result['interpretasi'] ?? '') ?></p>
    </div>

    <!-- Snapshot Dataset Collapsible -->
    <div class="card-panel">
        <div class="card-panel-header">
            <h3 class="card-panel-title"><i data-lucide="database"></i> Snapshot Dataset (<?= count($snapshot) ?> Baris)</h3>
            <button class="btn btn-secondary-dark" type="button" data-bs-toggle="collapse" data-bs-target="#snapshotCollapse">
                Tampilkan / Sembunyikan
            </button>
        </div>
        <div class="collapse" id="snapshotCollapse">
            <div class="table-responsive-dark">
                <table class="table-dark-custom">
                    <thead>
                        <tr>
                            <th>Periode</th>
                            <th class="text-end">X1: Inflasi (%)</th>
                            <th class="text-end">X2: Harga Solar</th>
                            <th class="text-end">Y: Harga Aktual</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($snapshot as $s): ?>
                            <tr>
                                <td><?= e(format_periode_id($s['periode'])) ?></td>
                                <td class="td-num"><?= e(format_number_id($s['nilai_inflasi'], 4)) ?>%</td>
                                <td class="td-num"><?= e(format_rupiah($s['harga_solar'])) ?></td>
                                <td class="td-num td-primary"><?= e(format_rupiah($s['harga_aktual'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <?php
    $series = $diag['chart_series'] ?? [];
    $rLabels = json_encode(array_map(static fn ($x) => format_periode_short($x['periode']), $series), JSON_UNESCAPED_UNICODE);
    $rAktual = json_encode(array_map(static fn ($x) => (float) $x['aktual'], $series));
    $rPred = json_encode(array_map(static fn ($x) => (float) $x['prediksi'], $series));
    $pageScripts = <<<HTML
<script>
document.addEventListener('DOMContentLoaded', function () {
    const labels = {$rLabels};
    if (labels.length > 0 && document.getElementById('regressionFitChart')) {
        SiPahangCharts.renderLine('regressionFitChart', labels, [
            {
                label: 'Harga Aktual',
                data: {$rAktual},
                borderColor: '#10B981',
                backgroundColor: '#10B981',
                borderWidth: 2,
                tension: 0.2,
                pointRadius: 2.5,
            },
            {
                label: 'Estimasi Regresi (Fitted)',
                data: {$rPred},
                borderColor: '#6366F1',
                backgroundColor: '#6366F1',
                borderDash: [5, 4],
                borderWidth: 2,
                tension: 0.2,
                pointRadius: 2,
            }
        ], 'rupiah');
    }
});
</script>
HTML;
    ?>
<?php endif; ?>

