<?php
$authUser = Auth::user();
$adminName = (string) ($authUser['nama_lengkap'] ?? 'Administrator');
$parts = preg_split('/\s+/', trim($adminName)) ?: ['A'];
$initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
?>
<aside class="app-sidebar" aria-label="Navigasi utama">
    <a href="<?= e(url('/dashboard')) ?>" class="sidebar-brand">
        <img src="<?= e(asset('images/logo/mark.svg')) ?>" alt="Logo SiPahang">
        <div class="brand-text">
            <span class="brand-title">SiPahang</span>
            <span class="brand-subtitle">Harga Bahan Pokok Aceh</span>
        </div>
    </a>

    <nav class="sidebar-nav">
        <span class="nav-section-label">Utama</span>
        <a href="<?= e(url('/dashboard')) ?>"
           class="nav-link-item <?= is_active_nav('/dashboard') ? 'active' : '' ?>"
           title="Dashboard">
            <i data-lucide="layout-dashboard"></i>
            <span class="nav-label">Dashboard</span>
        </a>

        <span class="nav-section-label">Data Penelitian</span>
        <a href="<?= e(url('/inflasi')) ?>"
           class="nav-link-item <?= is_active_nav('/inflasi') ? 'active' : '' ?>"
           title="Data Inflasi">
            <i data-lucide="trending-up"></i>
            <span class="nav-label">Data Inflasi</span>
        </a>
        <a href="<?= e(url('/solar')) ?>"
           class="nav-link-item <?= is_active_nav('/solar') ? 'active' : '' ?>"
           title="Data Harga Solar">
            <i data-lucide="fuel"></i>
            <span class="nav-label">Data Harga Solar</span>
        </a>
        <a href="<?= e(url('/komoditas')) ?>"
           class="nav-link-item <?= is_active_nav('/komoditas') ? 'active' : '' ?>"
           title="Data Komoditas">
            <i data-lucide="package"></i>
            <span class="nav-label">Data Komoditas</span>
        </a>
        <a href="<?= e(url('/harga')) ?>"
           class="nav-link-item <?= is_active_nav('/harga') ? 'active' : '' ?>"
           title="Harga Bahan Pokok">
            <i data-lucide="shopping-basket"></i>
            <span class="nav-label">Harga Bahan Pokok</span>
        </a>

        <span class="nav-section-label">Pemodelan &amp; Hasil</span>
        <a href="<?= e(url('/regresi')) ?>"
           class="nav-link-item <?= is_active_nav('/regresi') ? 'active' : '' ?>"
           title="Analisis Regresi">
            <i data-lucide="chart-no-axes-combined"></i>
            <span class="nav-label">Analisis Regresi</span>
        </a>
        <a href="<?= e(url('/prediksi')) ?>"
           class="nav-link-item <?= is_active_nav('/prediksi') ? 'active' : '' ?>"
           title="Prediksi Prophet">
            <i data-lucide="chart-line"></i>
            <span class="nav-label">Prediksi Prophet</span>
        </a>
        <a href="<?= e(url('/riwayat')) ?>"
           class="nav-link-item <?= is_active_nav('/riwayat') ? 'active' : '' ?>"
           title="Riwayat Analisis">
            <i data-lucide="history"></i>
            <span class="nav-label">Riwayat</span>
        </a>
    </nav>

    <div class="sidebar-footer">
        <div class="admin-chip">
            <div class="admin-avatar"><?= e($initials) ?></div>
            <div class="admin-info">
                <span class="admin-name"><?= e($adminName) ?></span>
                <span class="admin-role">Administrator</span>
            </div>
        </div>

        <form action="<?= e(url('/logout')) ?>" method="POST">
            <?= Csrf::field() ?>
            <button type="submit" class="btn-logout" title="Logout">
                <i data-lucide="log-out"></i>
                <span class="logout-label">Keluar</span>
            </button>
        </form>
    </div>
</aside>

