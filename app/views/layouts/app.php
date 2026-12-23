<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? 'Dashboard') ?> — SiPahang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= e(asset('css/main.css')) ?>" rel="stylesheet">
</head>
<body>
    <div class="app-shell">
        <?php require dirname(__DIR__) . '/partials/sidebar.php'; ?>
        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <div class="app-main">
            <?php require dirname(__DIR__) . '/partials/topbar.php'; ?>

            <main class="app-content">
                <?= $content ?>
            </main>

            <footer class="app-footer">
                <span>SiPahang — Analisis &amp; Prediksi Harga Bahan Pokok Provinsi Aceh</span>
                <span>Prophet &amp; Regresi Linier Berganda · BPS · PT Pertamina · PIHPS Nasional</span>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script src="https://unpkg.com/lucide@0.460.0/dist/umd/lucide.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="<?= e(asset('js/sidebar.js')) ?>"></script>
    <script src="<?= e(asset('js/notifications.js')) ?>"></script>
    <script src="<?= e(asset('js/charts.js')) ?>"></script>
    <script src="<?= e(asset('js/main.js')) ?>"></script>
    <?php require dirname(__DIR__) . '/partials/alerts.php'; ?>
    <?php if (!empty($pageScripts)): ?>
        <?= $pageScripts ?>
    <?php endif; ?>
</body>
</html>

