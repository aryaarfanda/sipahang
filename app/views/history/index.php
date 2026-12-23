<div class="page-header">
    <div>
        <h2 class="page-title">Riwayat Analisis &amp; Prediksi</h2>
        <p class="page-subtitle">Arsip seluruh proses Regresi Linier Berganda dan prediksi Prophet beserta snapshot dataset masing-masing.</p>
    </div>
</div>

<div class="card-panel">
    <div class="table-toolbar">
        <form method="GET" action="<?= e(url('/riwayat')) ?>" class="filter-form">
            <div>
                <label class="form-label mb-1">Metode</label>
                <select name="metode" class="form-select input-sm-dark">
                    <option value="">Semua Metode</option>
                    <option value="regresi" <?= $method === 'regresi' ? 'selected' : '' ?>>Regresi Linier Berganda</option>
                    <option value="prophet" <?= $method === 'prophet' ? 'selected' : '' ?>>Prophet</option>
                </select>
            </div>
            <div>
                <label class="form-label mb-1">Komoditas</label>
                <select name="komoditas" class="form-select input-sm-dark" style="min-width:200px;">
                    <option value="">Semua Komoditas</option>
                    <?php foreach ($commodities as $c): ?>
                        <option value="<?= (int) $c['id_komoditas'] ?>" <?= $selectedCommodity === (int) $c['id_komoditas'] ? 'selected' : '' ?>>
                            <?= e($c['nama_komoditas']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label class="form-label mb-1">Dari Tanggal</label>
                <input type="date" name="dari" value="<?= e($fromRaw) ?>" class="form-control input-sm-dark">
            </div>
            <div>
                <label class="form-label mb-1">Sampai Tanggal</label>
                <input type="date" name="sampai" value="<?= e($toRaw) ?>" class="form-control input-sm-dark">
            </div>
            <button type="submit" class="btn btn-secondary-dark"><i data-lucide="filter"></i> Filter</button>
            <a href="<?= e(url('/riwayat')) ?>" class="btn btn-secondary-dark">Reset</a>
        </form>
        <span style="font-size:12.5px;color:#94A3B8;">Total: <strong style="color:#F8FAFC;"><?= $total ?></strong> proses</span>
    </div>

    <?php if (!empty($items)): ?>
        <div class="table-responsive-dark">
            <table class="table-dark-custom">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Komoditas</th>
                        <th>Metode</th>
                        <th>Rentang Dataset</th>
                        <th class="text-end">n</th>
                        <th>Status</th>
                        <th>Waktu Proses</th>
                        <th class="text-end">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $run): ?>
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
                            <td class="td-num"><?= (int) $run['jumlah_observasi'] ?></td>
                            <td><?= status_badge_html((string) $run['status']) ?></td>
                            <td><?= e(format_datetime_id($run['created_at'])) ?></td>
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

        <div class="pagination-bar">
            <span>Halaman <?= $page ?> dari <?= $totalPages ?></span>
            <div class="pagination-links">
                <?php for ($p = max(1, $page - 2); $p <= min($totalPages, $page + 2); $p++): ?>
                    <a class="page-link-btn <?= $p === $page ? 'active' : '' ?>"
                       href="<?= e(url('/riwayat?' . http_build_query(['metode' => $method, 'komoditas' => $selectedCommodity ?? '', 'dari' => $fromRaw, 'sampai' => $toRaw, 'page' => $p]))) ?>">
                        <?= $p ?>
                    </a>
                <?php endfor; ?>
            </div>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <div class="empty-state-icon"><i data-lucide="history"></i></div>
            <h3>Belum Ada Riwayat</h3>
            <p>Setiap proses Regresi Linier Berganda dan prediksi Prophet akan otomatis tercatat di halaman ini.</p>
        </div>
    <?php endif; ?>
</div>

