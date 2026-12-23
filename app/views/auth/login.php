<div class="auth-card">
    <div class="d-flex align-items-center gap-3 mb-4">
        <img src="<?= e(asset('images/logo/mark.svg')) ?>" alt="Logo SiPahang" width="44" height="44">
        <div>
            <h1 style="font-size:20px;font-weight:700;margin:0;color:#F8FAFC;">SiPahang</h1>
            <p style="font-size:12.5px;color:#94A3B8;margin:0;">Sistem Analisis &amp; Prediksi Harga Bahan Pokok</p>
        </div>
    </div>

    <h2 style="font-size:16px;font-weight:600;margin:0 0 4px;">Masuk Administrator</h2>
    <p style="font-size:13px;color:#94A3B8;margin:0 0 22px;">
        Gunakan akun administrator terdaftar untuk mengelola dataset dan menjalankan pemodelan.
    </p>

    <form action="<?= e(url('/login')) ?>" method="POST" autocomplete="off">
        <?= Csrf::field() ?>

        <div class="mb-3">
            <label for="username" class="form-label">Username</label>
            <input
                type="text"
                class="form-control"
                id="username"
                name="username"
                placeholder="Masukkan username"
                required
                autofocus
            >
        </div>

        <div class="mb-4">
            <label for="password" class="form-label">Password</label>
            <input
                type="password"
                class="form-control"
                id="password"
                name="password"
                placeholder="Masukkan password"
                required
            >
        </div>

        <button type="submit" class="btn btn-primary w-100 justify-content-center py-2">
            <i data-lucide="log-in"></i>
            <span>Masuk ke Dashboard</span>
        </button>
    </form>

    <div class="mt-4 pt-3 text-center" style="border-top:1px solid #263244;font-size:11.5px;color:#94A3B8;">
        Provinsi Aceh · Prophet &amp; Regresi Linier Berganda
    </div>
</div>

