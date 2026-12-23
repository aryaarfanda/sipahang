<?php
$authUser = Auth::user();
$breadcrumb = $breadcrumb ?? [$pageTitle ?? 'Dashboard'];
?>
<header class="app-topbar">
    <div class="topbar-left">
        <button type="button" class="icon-btn" id="sidebarToggle" aria-label="Tampilkan atau ciutkan sidebar">
            <i data-lucide="panel-left"></i>
        </button>
        <div class="topbar-titles">
            <div class="topbar-breadcrumb">
                <span>SiPahang</span>
                <?php foreach ($breadcrumb as $crumb): ?>
                    <span class="sep">/</span>
                    <span><?= e($crumb) ?></span>
                <?php endforeach; ?>
            </div>
            <h1 class="topbar-title"><?= e($pageTitle ?? 'Dashboard') ?></h1>
        </div>
    </div>

    <div class="topbar-right">
        <span class="d-none d-md-inline text-end" style="font-size:12.5px; color:#CBD5E1;">
            <?= e($authUser['nama_lengkap'] ?? 'Administrator') ?>
            <span class="d-block" style="font-size:11px; color:#94A3B8;">Administrator</span>
        </span>
    </div>
</header>

