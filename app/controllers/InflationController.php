<?php

declare(strict_types=1);

class InflationController extends Controller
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

        $model = new Inflation();
        $total = $model->countAll($search, $from, $to);
        $items = $model->all($search, $from, $to, $perPage, $offset);
        $chartSeries = $model->getSeries(36);

        $this->render('inflation/index', [
            'pageTitle' => 'Data Inflasi Provinsi Aceh',
            'breadcrumb' => ['Data Penelitian', 'Data Inflasi'],
            'items' => $items,
            'total' => $total,
            'page' => $page,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
            'search' => $search,
            'fromRaw' => (string) ($_GET['dari'] ?? ''),
            'toRaw' => (string) ($_GET['sampai'] ?? ''),
            'chartSeries' => $chartSeries,
        ]);
    }

    public function store(): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $periode = normalize_periode($_POST['periode'] ?? null);
        $rawNilai = str_replace(',', '.', trim((string) ($_POST['nilai_inflasi'] ?? '')));
        $sumber = trim((string) ($_POST['sumber_data'] ?? 'BPS Provinsi Aceh'));

        if ($periode === null) {
            Flash::set('error', 'Periode inflasi tidak valid. Gunakan format bulan dan tahun yang benar.');
            $this->redirect('/inflasi');
        }
        if ($rawNilai === '' || !is_numeric($rawNilai)) {
            Flash::set('error', 'Nilai inflasi wajib berupa angka yang valid.');
            $this->redirect('/inflasi');
        }

        $model = new Inflation();
        if ($model->existsByPeriode($periode)) {
            Flash::set('error', 'Data inflasi untuk periode ' . format_periode_id($periode) . ' sudah terdaftar.');
            $this->redirect('/inflasi');
        }

        $model->create($periode, (float) $rawNilai, $sumber !== '' ? $sumber : 'BPS Provinsi Aceh');
        Flash::set('success', 'Data inflasi periode ' . format_periode_id($periode) . ' berhasil ditambahkan.');
        $this->redirect('/inflasi');
    }

    public function update(string $id): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $rowId = (int) $id;
        $model = new Inflation();
        if (!$model->find($rowId)) {
            Flash::set('error', 'Data inflasi tidak ditemukan.');
            $this->redirect('/inflasi');
        }

        $periode = normalize_periode($_POST['periode'] ?? null);
        $rawNilai = str_replace(',', '.', trim((string) ($_POST['nilai_inflasi'] ?? '')));
        $sumber = trim((string) ($_POST['sumber_data'] ?? 'BPS Provinsi Aceh'));

        if ($periode === null || $rawNilai === '' || !is_numeric($rawNilai)) {
            Flash::set('error', 'Periode atau nilai inflasi tidak valid.');
            $this->redirect('/inflasi');
        }

        if ($model->existsByPeriode($periode, $rowId)) {
            Flash::set('error', 'Periode ' . format_periode_id($periode) . ' sudah digunakan oleh baris data lain.');
            $this->redirect('/inflasi');
        }

        $model->update($rowId, $periode, (float) $rawNilai, $sumber !== '' ? $sumber : 'BPS Provinsi Aceh');
        Flash::set('success', 'Data inflasi berhasil diperbarui.');
        $this->redirect('/inflasi');
    }

    public function delete(string $id): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $model = new Inflation();
        $row = $model->find((int) $id);
        if (!$row) {
            Flash::set('error', 'Data inflasi tidak ditemukan.');
            $this->redirect('/inflasi');
        }

        $model->delete((int) $id);
        Flash::set('success', 'Data inflasi periode ' . format_periode_id($row['periode']) . ' berhasil dihapus.');
        $this->redirect('/inflasi');
    }

    public function importCsv(): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $file = $_FILES['csv_file'] ?? null;
        if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
            Flash::set('error', 'Pilih file CSV yang valid terlebih dahulu.');
            $this->redirect('/inflasi');
        }

        $ext = strtolower(pathinfo((string) $file['name'], PATHINFO_EXTENSION));
        if ($ext !== 'csv') {
            Flash::set('error', 'Hanya file berformat .csv yang diizinkan.');
            $this->redirect('/inflasi');
        }

        if (($file['size'] ?? 0) > 5 * 1024 * 1024) {
            Flash::set('error', 'Ukuran file melebihi batas 5 MB.');
            $this->redirect('/inflasi');
        }

        $handle = fopen((string) $file['tmp_name'], 'r');
        if (!$handle) {
            Flash::set('error', 'Gagal membaca file CSV.');
            $this->redirect('/inflasi');
        }

        // Deteksi delimiter otomatis (, atau ;)
        $firstLine = (string) fgets($handle);
        rewind($handle);
        $delimiter = (substr_count($firstLine, ';') > substr_count($firstLine, ',')) ? ';' : ',';

        $bulanMap = [
            'januari' => 1, 'februari' => 2, 'maret' => 3, 'april' => 4,
            'mei' => 5, 'juni' => 6, 'juli' => 7, 'agustus' => 8,
            'september' => 9, 'oktober' => 10, 'november' => 11, 'desember' => 12,
        ];

        $model = new Inflation();
        $inserted = 0;
        $skipped = 0;
        $line = 0;

        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            $line++;
            if ($line === 1) {
                $firstCol = strtolower(trim((string) ($row[0] ?? '')));
                if (str_contains($firstCol, 'periode') || str_contains($firstCol, 'bps_kode')) {
                    continue;
                }
            }

            $periode = null;
            $nilai = '';
            $sumber = 'BPS Provinsi Aceh';

            // Format BPS (6 kolom): kode;nama_prov;tahun;bulan;tingkat_inflasi_bulanan;satuan
            if (count($row) >= 5 && is_numeric(trim((string) ($row[2] ?? '')))) {
                $tahun = (int) trim((string) $row[2]);
                $bulanKey = strtolower(trim((string) ($row[3] ?? '')));
                if (isset($bulanMap[$bulanKey]) && $tahun >= 1900 && $tahun <= 2100) {
                    $periode = sprintf('%04d-%02d-01', $tahun, $bulanMap[$bulanKey]);
                }
                $nilai = str_replace(',', '.', trim((string) ($row[4] ?? '')));
                $prov = trim((string) ($row[1] ?? 'Aceh'));
                $sumber = "BPS Provinsi {$prov}";
            } elseif (count($row) >= 2) {
                // Format standar: periode,nilai_inflasi,sumber_data
                $periode = normalize_periode($row[0] ?? null);
                $nilai = str_replace(',', '.', trim((string) ($row[1] ?? '')));
                $sumber = trim((string) ($row[2] ?? 'BPS Provinsi Aceh'));
            } else {
                continue;
            }

            if ($periode === null || $nilai === '' || !is_numeric($nilai) || $model->existsByPeriode($periode)) {
                $skipped++;
                continue;
            }

            $model->create($periode, (float) $nilai, $sumber !== '' ? $sumber : 'BPS Provinsi Aceh');
            $inserted++;
        }
        fclose($handle);

        Flash::set('success', "Impor CSV selesai: {$inserted} baris ditambahkan, {$skipped} baris dilewati (kosong/duplikat/tidak valid).");
        $this->redirect('/inflasi');
    }
}

