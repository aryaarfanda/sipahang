<div class="page-header">
    <div>
        <h2 class="page-title">Analisis Regresi Linier Berganda</h2>
        <p class="page-subtitle">Menguji hubungan Inflasi Provinsi Aceh (X1) dan Harga BBM Solar (X2) terhadap harga masing-masing komoditas (Y).</p>
    </div>
    <span class="service-pill <?= $pythonOnline ? 'online' : 'offline' ?>">
        <span class="dot"></span>
        Python API: <?= $pythonOnline ? 'Aktif' : 'Offline' ?>
    </span>
</div>

<?php if (!$pythonOnline): ?>
<div class="callout-note warning mb-3">
    <i data-lucide="alert-triangle"></i>
    <div>
        <strong>Layanan Python belum aktif.</strong> Jalankan perintah <code>python python-service/main.py</code> terlebih dahulu agar perhitungan regresi dapat dijalankan.
    </div>
</div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card-panel">
            <div class="card-panel-header">
                <div>
                    <h3 class="card-panel-title"><i data-lucide="sliders"></i> Jalankan Analisis Baru</h3>
                    <p class="card-panel-desc">Model: Y = a + b1·X1 + b2·X2 + e (taraf α = <?= e(number_format((float) $alpha, 2)) ?>)</p>
                </div>
            </div>

            <form method="POST" action="<?= e(url('/regresi/run')) ?>" data-loading-submit="Menjalankan analisis...">
                <?= Csrf::field() ?>
                <div class="mb-3">
                    <label class="form-label">Komoditas (Variabel Dependen Y)</label>
                    <select name="id_komoditas" class="form-select" required>
                        <option value="">— Pilih Komoditas —</option>
                        <?php foreach ($commodities as $c): ?>
                            <option value="<?= (int) $c['id_komoditas'] ?>">
                                <?= e($c['nama_komoditas']) ?> (<?= e($c['satuan']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis BBM Solar (Variabel X2)</label>
                    <select name="jenis_bbm" class="form-select" required>
                        <?php foreach ($solarTypes as $type): ?>
                            <option value="<?= e($type) ?>" <?= $type === $defaultSolarType ? 'selected' : '' ?>>
                                <?= e($type) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <span class="form-text-muted">Memastikan JOIN periode tidak menggandakan baris saat ada lebih dari satu jenis BBM.</span>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <label class="form-label">Periode Awal (opsional)</label>
                        <input type="month" name="periode_awal" class="form-control">
                    </div>
                    <div class="col-6">
                        <label class="form-label">Periode Akhir (opsional)</label>
                        <input type="month" name="periode_akhir" class="form-control">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-100 justify-content-center" <?= !$pythonOnline ? 'disabled' : '' ?>>
                    <i data-lucide="play"></i> Jalankan Analisis Regresi
                </button>
            </form>

            <div class="mt-3 pt-3" style="border-top:1px solid #263244;font-size:12px;color:#94A3B8;">
                <strong style="color:#CBD5E1;">Persyaratan Data:</strong> Minimum <?= (int) $minObs ?> observasi bulanan berpasangan (inflasi, Solar, dan harga komoditas pada periode yang sama). Pengujian mencakup Normalitas (Shapiro-Wilk &amp; Jarque-Bera), Multikolinearitas (VIF), Heteroskedastisitas (Breusch-Pagan), dan Autokorelasi (Durbin-Watson).
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card-panel h-100">
            <div class="card-panel-header">
                <div>
                    <h3 class="card-panel-title"><i data-lucide="history"></i> Riwayat Regresi Terbaru</h3>
                    <p class="card-panel-desc">10 proses analisis terakhir yang tersimpan sebagai snapshot.</p>
                </div>
            </div>

            <?php if (!empty($recentRuns)): ?>
                <div class="table-responsive-dark">
                    <table class="table-dark-custom">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Komoditas</th>
                                <th>Rentang</th>
                                <th class="text-end">R²</th>
                                <th>Status</th>
                                <th class="text-end">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentRuns as $run): ?>
                                <tr>
                                    <td>#<?= (int) $run['id_run'] ?></td>
                                    <td class="td-primary"><?= e($run['nama_komoditas']) ?></td>
                                    <td><?= e(format_periode_short($run['periode_mulai'])) ?> – <?= e(format_periode_short($run['periode_akhir'])) ?></td>
                                    <td class="td-num"><?= $run['nilai_r2'] !== null ? e(format_number_id($run['nilai_r2'], 4)) : '-' ?></td>
                                    <td><?= status_badge_html((string) $run['status']) ?></td>
                                    <td class="text-end">
                                        <a href="<?= e(url('/regresi/hasil/' . $run['id_run'])) ?>" class="btn-icon-action" title="Lihat Hasil">
                                            <i data-lucide="eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <div class="empty-state-icon"><i data-lucide="chart-no-axes-combined"></i></div>
                    <h3>Belum Ada Hasil Regresi</h3>
                    <p>Pilih komoditas di samping untuk menjalankan analisis regresi linier berganda pertama Anda.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

