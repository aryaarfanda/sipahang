<div class="page-header">
    <div>
        <h2 class="page-title">Prediksi Harga Menggunakan Prophet</h2>
        <p class="page-subtitle">Perkiraan harga komoditas berbasis deret waktu historis bulanan dengan evaluasi kronologis MAE, RMSE, dan MAPE.</p>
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
        <strong>Layanan Python belum aktif.</strong> Jalankan perintah <code>python python-service/main.py</code> terlebih dahulu agar model Prophet dapat dijalankan.
    </div>
</div>
<?php endif; ?>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="card-panel">
            <div class="card-panel-header">
                <div>
                    <h3 class="card-panel-title"><i data-lucide="sparkles"></i> Jalankan Prediksi Baru</h3>
                    <p class="card-panel-desc">Hanya menggunakan data historis harga komoditas (ds, y).</p>
                </div>
            </div>

            <form method="POST" action="<?= e(url('/prediksi/run')) ?>" data-loading-submit="Melatih model Prophet...">
                <?= Csrf::field() ?>
                <div class="mb-3">
                    <label class="form-label">Komoditas</label>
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
                    <label class="form-label">Jumlah Bulan Prediksi (1–36)</label>
                    <input type="number" name="forecast_period" class="form-control" min="1" max="36" value="6" required>
                    <span class="form-text-muted">Horizon prediksi ke depan setelah bulan historis terakhir.</span>
                </div>

                <div class="mb-3">
                    <label class="form-label">Proporsi Data Training (Evaluasi Kronologis)</label>
                    <select name="train_ratio" class="form-select">
                        <option value="0.7" <?= abs($defaultRatio - 0.7) < 0.01 ? 'selected' : '' ?>>70% Training / 30% Testing</option>
                        <option value="0.8" <?= abs($defaultRatio - 0.8) < 0.01 ? 'selected' : '' ?>>80% Training / 20% Testing</option>
                        <option value="0.85" <?= abs($defaultRatio - 0.85) < 0.01 ? 'selected' : '' ?>>85% Training / 15% Testing</option>
                    </select>
                    <span class="form-text-muted">MAE, RMSE, dan MAPE dihitung pada data testing, bukan data training.</span>
                </div>

                <button type="submit" class="btn btn-primary w-100 justify-content-center" <?= !$pythonOnline ? 'disabled' : '' ?>>
                    <i data-lucide="play"></i> Jalankan Prediksi Prophet
                </button>
            </form>

            <div class="mt-3 pt-3" style="border-top:1px solid #263244;font-size:12px;color:#94A3B8;">
                <strong style="color:#CBD5E1;">Catatan:</strong> Minimum <?= (int) $minObs ?> bulan data historis agar Prophet dapat memisahkan pola musiman tahunan dan evaluasi kronologis. Proses dapat memakan waktu 5–30 detik.
            </div>
        </div>
    </div>

    <div class="col-lg-7">
        <div class="card-panel h-100">
            <div class="card-panel-header">
                <div>
                    <h3 class="card-panel-title"><i data-lucide="history"></i> Riwayat Prediksi Terbaru</h3>
                    <p class="card-panel-desc">10 proses prediksi Prophet terakhir.</p>
                </div>
            </div>

            <?php if (!empty($recentRuns)): ?>
                <div class="table-responsive-dark">
                    <table class="table-dark-custom">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Komoditas</th>
                                <th class="text-end">Horizon</th>
                                <th class="text-end">MAPE</th>
                                <th>Status</th>
                                <th class="text-end">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentRuns as $run): ?>
                                <tr>
                                    <td>#<?= (int) $run['id_run'] ?></td>
                                    <td class="td-primary"><?= e($run['nama_komoditas']) ?></td>
                                    <td class="td-num"><?= $run['forecast_period'] !== null ? (int) $run['forecast_period'] . ' bln' : '-' ?></td>
                                    <td class="td-num">
                                        <?= $run['mape'] !== null ? e(format_number_id($run['mape'], 2) . '%') : '-' ?>
                                    </td>
                                    <td><?= status_badge_html((string) $run['status']) ?></td>
                                    <td class="text-end">
                                        <a href="<?= e(url('/prediksi/hasil/' . $run['id_run'])) ?>" class="btn-icon-action" title="Lihat Hasil">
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
                    <div class="empty-state-icon"><i data-lucide="chart-line"></i></div>
                    <h3>Belum Ada Hasil Prediksi</h3>
                    <p>Pilih komoditas di samping untuk menjalankan prediksi Prophet pertama Anda.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

