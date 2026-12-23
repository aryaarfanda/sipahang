<?php

declare(strict_types=1);

class PriceController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();

        $commodityId = isset($_GET['komoditas']) && ctype_digit((string) $_GET['komoditas'])
            ? (int) $_GET['komoditas']
            : null;
        $search = trim((string) ($_GET['q'] ?? ''));
        $from = normalize_periode($_GET['dari'] ?? null);
        $to = normalize_periode($_GET['sampai'] ?? null);
        $page = max(1, (int) ($_GET['page'] ?? 1));
        $perPage = 15;
        $offset = ($page - 1) * $perPage;

        $commodityModel = new Commodity();
        $priceModel = new CommodityPrice();

        $total = $priceModel->countAll($commodityId, $search, $from, $to);
        $items = $priceModel->all($commodityId, $search, $from, $to, $perPage, $offset);
        $simulationCount = $priceModel->countSimulationRows();
        $pythonOnline = (new PythonService())->health();

        $this->render('prices/index', [
            'pageTitle' => 'Data Harga Bahan Pokok',
            'breadcrumb' => ['Data Penelitian', 'Harga Bahan Pokok'],
            'items' => $items,
            'commodities' => $commodityModel->allWithStats(),
            'selectedCommodity' => $commodityId,
            'search' => $search,
            'fromRaw' => (string) ($_GET['dari'] ?? ''),
            'toRaw' => (string) ($_GET['sampai'] ?? ''),
            'total' => $total,
            'page' => $page,
            'totalPages' => max(1, (int) ceil($total / $perPage)),
            'simulationCount' => $simulationCount,
            'pythonOnline' => $pythonOnline,
        ]);
    }

    public function store(): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $commodityId = (int) ($_POST['id_komoditas'] ?? 0);
        $periode = normalize_periode($_POST['periode'] ?? null);
        $hargaClean = preg_replace('/[^\d.]/', '', str_replace(',', '.', trim((string) ($_POST['harga'] ?? ''))));
        $sumber = trim((string) ($_POST['sumber_data'] ?? 'PIHPS Nasional'));

        $commodityModel = new Commodity();
        if (!$commodityModel->find($commodityId)) {
            Flash::set('error', 'Komoditas yang dipilih tidak valid.');
            $this->redirect('/harga');
        }
        if ($periode === null) {
            Flash::set('error', 'Periode harga tidak valid.');
            $this->redirect('/harga');
        }
        if ($hargaClean === '' || !is_numeric($hargaClean) || (float) $hargaClean <= 0) {
            Flash::set('error', 'Harga komoditas harus berupa angka lebih dari nol.');
            $this->redirect('/harga');
        }

        $model = new CommodityPrice();
        if ($model->existsByCommodityAndPeriode($commodityId, $periode)) {
            Flash::set('error', 'Data harga untuk komoditas dan periode ' . format_periode_id($periode) . ' sudah terdaftar.');
            $this->redirect('/harga');
        }

        $model->create($commodityId, $periode, (float) $hargaClean, $sumber !== '' ? $sumber : 'PIHPS Nasional');
        Flash::set('success', 'Data harga periode ' . format_periode_id($periode) . ' berhasil ditambahkan.');
        $this->redirect('/harga');
    }

    public function update(string $id): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $rowId = (int) $id;
        $model = new CommodityPrice();
        if (!$model->find($rowId)) {
            Flash::set('error', 'Data harga tidak ditemukan.');
            $this->redirect('/harga');
        }

        $commodityId = (int) ($_POST['id_komoditas'] ?? 0);
        $periode = normalize_periode($_POST['periode'] ?? null);
        $hargaClean = preg_replace('/[^\d.]/', '', str_replace(',', '.', trim((string) ($_POST['harga'] ?? ''))));
        $sumber = trim((string) ($_POST['sumber_data'] ?? 'PIHPS Nasional'));

        if ($commodityId <= 0 || $periode === null || $hargaClean === '' || !is_numeric($hargaClean) || (float) $hargaClean <= 0) {
            Flash::set('error', 'Input komoditas, periode, atau harga tidak valid.');
            $this->redirect('/harga');
        }

        if ($model->existsByCommodityAndPeriode($commodityId, $periode, $rowId)) {
            Flash::set('error', 'Kombinasi komoditas dan periode ' . format_periode_id($periode) . ' sudah terdaftar.');
            $this->redirect('/harga');
        }

        $model->update($rowId, $commodityId, $periode, (float) $hargaClean, $sumber !== '' ? $sumber : 'PIHPS Nasional');
        Flash::set('success', 'Data harga bahan pokok berhasil diperbarui.');
        $this->redirect('/harga');
    }

    public function delete(string $id): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $model = new CommodityPrice();
        $row = $model->find((int) $id);
        if (!$row) {
            Flash::set('error', 'Data harga tidak ditemukan.');
            $this->redirect('/harga');
        }

        $model->delete((int) $id);
        Flash::set('success', 'Data harga periode ' . format_periode_id($row['periode']) . ' berhasil dihapus.');
        $this->redirect('/harga');
    }

    public function previewImport(): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $file = $_FILES['import_file'] ?? null;
        $aggregation = (string) ($_POST['aggregation'] ?? 'mean');
        $sumberData = trim((string) ($_POST['sumber_data'] ?? 'PIHPS Nasional'));

        if (!$file) {
            Flash::set('error', 'Pilih file .xlsx atau .csv terlebih dahulu.');
            $this->redirect('/harga');
        }

        try {
            $svc = new PihpsImportService();
            $preview = $svc->parseUpload($file, $aggregation, $sumberData !== '' ? $sumberData : 'PIHPS Nasional');
            $_SESSION['_pihps_import_preview'] = $preview;

            $simulationCount = (new CommodityPrice())->countSimulationRows();

            $this->render('prices/preview', [
                'pageTitle' => 'Pratinjau Impor PIHPS',
                'breadcrumb' => ['Data Penelitian', 'Harga Bahan Pokok', 'Pratinjau Impor'],
                'preview' => $preview,
                'simulationCount' => $simulationCount,
            ]);
        } catch (Throwable $e) {
            Flash::set('error', $e->getMessage());
            $this->redirect('/harga');
        }
    }

    public function confirmImport(): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $preview = $_SESSION['_pihps_import_preview'] ?? null;
        if (!is_array($preview) || empty($preview['items'])) {
            Flash::set('error', 'Tidak ada data pratinjau impor yang aktif. Silakan unggah ulang file Anda.');
            $this->redirect('/harga');
        }

        $overwrite = !empty($_POST['overwrite_existing']);
        $clearSim = !empty($_POST['clear_simulation']);

        $priceModel = new CommodityPrice();
        $db = Database::getInstance();
        $inserted = 0;
        $updated = 0;
        $skipped = 0;
        $clearedSim = 0;

        $db->beginTransaction();
        try {
            if ($clearSim) {
                $clearedSim = $priceModel->clearSimulationRows();
            }

            foreach ($preview['items'] as $item) {
                $cid = (int) $item['id_komoditas'];
                $periode = (string) $item['periode'];
                $harga = (float) $item['harga'];
                $sumber = (string) $item['sumber_data'];

                $exists = $priceModel->existsByCommodityAndPeriode($cid, $periode);
                if ($exists) {
                    if ($overwrite) {
                        $priceModel->upsert($cid, $periode, $harga, $sumber);
                        $updated++;
                    } else {
                        $skipped++;
                    }
                } else {
                    $priceModel->create($cid, $periode, $harga, $sumber);
                    $inserted++;
                }
            }
            $db->commit();
        } catch (Throwable $e) {
            $db->rollBack();
            app_log('ERROR', 'Konfirmasi impor PIHPS gagal', ['error' => $e->getMessage()]);
            Flash::set('error', 'Gagal menyimpan hasil impor ke database: ' . $e->getMessage());
            $this->redirect('/harga');
        }

        unset($_SESSION['_pihps_import_preview']);
        $msg = "Impor PIHPS selesai: {$inserted} baru, {$updated} diperbarui, {$skipped} dilewati";
        if ($clearedSim > 0) {
            $msg .= " ({$clearedSim} baris [SIMULASI] dihapus).";
        } else {
            $msg .= '.';
        }
        Flash::set('success', $msg);
        $this->redirect('/harga');
    }

    public function clearSimulation(): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $deleted = (new CommodityPrice())->clearSimulationRows();
        Flash::set('info', "{$deleted} baris harga berlabel [SIMULASI] berhasil dihapus. Data inflasi BPS dan Solar Pertamina tetap aman.");
        $this->redirect('/harga');
    }

    public function importCsv(): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $file = $_FILES['csv_file'] ?? null;
        if (!$file) {
            Flash::set('error', 'Pilih file CSV yang valid terlebih dahulu.');
            $this->redirect('/harga');
        }
        try {
            $svc = new PihpsImportService();
            $preview = $svc->parseUpload($file, 'mean', 'PIHPS Nasional');
            $_SESSION['_pihps_import_preview'] = $preview;
            $this->render('prices/preview', [
                'pageTitle' => 'Pratinjau Impor PIHPS',
                'breadcrumb' => ['Data Penelitian', 'Harga Bahan Pokok', 'Pratinjau Impor'],
                'preview' => $preview,
                'simulationCount' => (new CommodityPrice())->countSimulationRows(),
            ]);
        } catch (Throwable $e) {
            Flash::set('error', $e->getMessage());
            $this->redirect('/harga');
        }
    }
}

