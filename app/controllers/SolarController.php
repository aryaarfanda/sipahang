<?php

declare(strict_types=1);

class SolarController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();

        $search = trim((string) ($_GET['q'] ?? ''));
        $from = normalize_periode($_GET['dari'] ?? null);
        $to = normalize_periode($_GET['sampai'] ?? null);
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 15;
        $offset = ($page - 1) * $perPage;

        $cfg = require dirname(__DIR__, 2) . '/config/app.php';
        $defaultType = (string) $cfg['research']['default_solar_type'];

        $model = new Solar();
        $total = $model->countAll($search, $from, $to);
        $items = $model->all($search, $from, $to, $perPage, $offset);
        $chartSeries = $model->getSeries($defaultType, 36);

        $this->render('solar/index', [
            'pageTitle' => 'Data Harga BBM Solar',
            'breadcrumb' => ['Data Penelitian', 'Data Solar'],
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
            'search' => $search,
            'fromRaw' => (string) ($_GET['dari'] ?? ''),
            'toRaw' => (string) ($_GET['sampai'] ?? ''),
            'defaultType' => $defaultType,
            'chartSeries' => $chartSeries,
        ]);
    }

    public function store(): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $periode = normalize_periode($_POST['periode'] ?? null);
        $jenis = trim((string) ($_POST['jenis_bbm'] ?? 'Solar'));
        $rawHarga = str_replace([',', '.'], '', trim((string) ($_POST['harga'] ?? '')));
        // Allow decimal input like 6800.50 if single dot near end
        $hargaClean = preg_replace('/[^\d.]/', '', str_replace(',', '.', trim((string) ($_POST['harga'] ?? ''))));
        $sumber = trim((string) ($_POST['sumber_data'] ?? 'PT Pertamina (Persero)'));

        if ($periode === null || $jenis === '') {
            Flash::set('error', 'Periode dan jenis BBM wajib diisi dengan benar.');
            $this->redirect('/solar');
        }
        if ($hargaClean === '' || !is_numeric($hargaClean) || (float) $hargaClean <= 0) {
            Flash::set('error', 'Harga Solar harus berupa angka lebih dari nol.');
            $this->redirect('/solar');
        }

        $model = new Solar();
        if ($model->existsByPeriodeAndType($periode, $jenis)) {
            Flash::set('error', "Data harga {$jenis} untuk periode " . format_periode_id($periode) . ' sudah terdaftar.');
            $this->redirect('/solar');
        }

        $model->create($periode, $jenis, (float) $hargaClean, $sumber !== '' ? $sumber : 'PT Pertamina (Persero)');
        Flash::set('success', "Data harga {$jenis} periode " . format_periode_id($periode) . ' berhasil ditambahkan.');
        $this->redirect('/solar');
    }

    public function update(string $id): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $rowId = (int) $id;
        $model = new Solar();
        if (!$model->find($rowId)) {
            Flash::set('error', 'Data harga Solar tidak ditemukan.');
            $this->redirect('/solar');
        }

        $periode = normalize_periode($_POST['periode'] ?? null);
        $jenis = trim((string) ($_POST['jenis_bbm'] ?? 'Solar'));
        $hargaClean = preg_replace('/[^\d.]/', '', str_replace(',', '.', trim((string) ($_POST['harga'] ?? ''))));
        $sumber = trim((string) ($_POST['sumber_data'] ?? 'PT Pertamina (Persero)'));

        if ($periode === null || $jenis === '' || $hargaClean === '' || !is_numeric($hargaClean) || (float) $hargaClean <= 0) {
            Flash::set('error', 'Input periode, jenis BBM, atau harga Solar tidak valid.');
            $this->redirect('/solar');
        }

        if ($model->existsByPeriodeAndType($periode, $jenis, $rowId)) {
            Flash::set('error', "Kombinasi {$jenis} dan periode " . format_periode_id($periode) . ' sudah ada.');
            $this->redirect('/solar');
        }

        $model->update($rowId, $periode, $jenis, (float) $hargaClean, $sumber !== '' ? $sumber : 'PT Pertamina (Persero)');
        Flash::set('success', 'Data harga Solar berhasil diperbarui.');
        $this->redirect('/solar');
    }

    public function delete(string $id): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $model = new Solar();
        $row = $model->find((int) $id);
        if (!$row) {
            Flash::set('error', 'Data harga Solar tidak ditemukan.');
            $this->redirect('/solar');
        }

        $model->delete((int) $id);
        Flash::set('success', 'Data harga Solar periode ' . format_periode_id($row['periode']) . ' berhasil dihapus.');
        $this->redirect('/solar');
    }

    public function importCsv(): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $file = $_FILES['csv_file'] ?? null;
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            Flash::set('error', 'Pilih file CSV yang valid terlebih dahulu.');
            $this->redirect('/solar');
        }
        if (strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION)) !== 'csv') {
            Flash::set('error', 'Hanya file berformat .csv yang diizinkan.');
            $this->redirect('/solar');
        }

        $handle = fopen((string) $file['tmp_name'], 'r');
        if (!$handle) {
            Flash::set('error', 'Gagal membaca file CSV.');
            $this->redirect('/solar');
        }

        $model = new Solar();
        $inserted = 0;
        $skipped = 0;
        $line = 0;

        while (($row = fgetcsv($handle, 0, ',')) !== false) {
            $line++;
            if (count($row) < 3) {
                continue;
            }
            if ($line === 1 && !is_numeric(trim((string) $row[2]))) {
                continue;
            }
            $periode = normalize_periode($row[0] ?? null);
            $jenis = trim((string) ($row[1] ?? 'Solar'));
            $harga = preg_replace('/[^\d.]/', '', str_replace(',', '.', trim((string) ($row[2] ?? ''))));
            $sumber = trim((string) ($row[3] ?? 'PT Pertamina (Persero)'));

            if ($periode === null || $jenis === '' || $harga === '' || !is_numeric($harga) || (float) $harga <= 0 || $model->existsByPeriodeAndType($periode, $jenis)) {
                $skipped++;
                continue;
            }

            $model->create($periode, $jenis, (float) $harga, $sumber !== '' ? $sumber : 'PT Pertamina (Persero)');
            $inserted++;
        }
        fclose($handle);

        Flash::set('success', "Impor CSV selesai: {$inserted} baris ditambahkan, {$skipped} baris dilewati.");
        $this->redirect('/solar');
    }
}

