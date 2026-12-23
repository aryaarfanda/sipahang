<?php

declare(strict_types=1);

class ForecastController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();

        $cfg = require dirname(__DIR__, 2) . '/config/app.php';
        $commodityModel = new Commodity();
        $prophetModel = new ProphetResult();
        $pythonSvc = new PythonService();

        $this->render('forecast/index', [
            'pageTitle' => 'Prediksi Harga Prophet',
            'breadcrumb' => ['Pemodelan', 'Prediksi Prophet'],
            'commodities' => $commodityModel->active(),
            'minObs' => $cfg['research']['min_prophet_obs'],
            'defaultRatio' => (float) $cfg['research']['default_train_ratio'],
            'recentRuns' => $prophetModel->recentRuns(10),
            'pythonOnline' => $pythonSvc->health(),
        ]);
    }

    public function run(): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $commodityId = (int) ($_POST['id_komoditas'] ?? 0);
        $forecastPeriod = (int) ($_POST['forecast_period'] ?? 6);
        $trainRatio = isset($_POST['train_ratio']) ? (float) $_POST['train_ratio'] : 0.8;

        if ($commodityId <= 0) {
            Flash::set('error', 'Pilih komoditas yang akan diprediksi terlebih dahulu.');
            $this->redirect('/prediksi');
        }
        if ($forecastPeriod < 1 || $forecastPeriod > 36) {
            Flash::set('error', 'Jumlah bulan prediksi harus berada di antara 1 sampai 36 bulan.');
            $this->redirect('/prediksi');
        }
        if ($trainRatio < 0.5 || $trainRatio > 0.95) {
            $trainRatio = 0.8;
        }

        try {
            $svc = new ForecastService();
            $runId = $svc->execute((int) Auth::id(), $commodityId, $forecastPeriod, $trainRatio);
            Flash::set('success', "Prediksi Prophet {$forecastPeriod} bulan berhasil dijalankan dan disimpan.");
            $this->redirect('/prediksi/hasil/' . $runId);
        } catch (Throwable $e) {
            Flash::set('error', $e->getMessage());
            $this->redirect('/prediksi');
        }
    }

    public function show(string $id): void
    {
        Auth::requireAuth();

        $runId = (int) $id;
        $runModel = new AnalysisRun();
        $run = $runModel->findWithMeta($runId);
        if (!$run || $run['jenis_analisis'] !== 'prophet') {
            Flash::set('error', 'Hasil prediksi Prophet tidak ditemukan.');
            $this->redirect('/prediksi');
        }

        $prophetModel = new ProphetResult();
        $summary = $prophetModel->findByRunId($runId);
        $testingRows = $summary ? $prophetModel->getForecastRows((int) $summary['id_prophet'], 'testing') : [];
        $forecastRows = $summary ? $prophetModel->getForecastRows((int) $summary['id_prophet'], 'forecast') : [];
        $snapshot = $runModel->getSnapshot($runId);
        $run['parameter'] = $run['parameter'] ? json_decode((string) $run['parameter'], true) : [];

        $this->render('forecast/result', [
            'pageTitle' => 'Hasil Prediksi Prophet — ' . $run['nama_komoditas'],
            'breadcrumb' => ['Pemodelan', 'Prediksi Prophet', 'Hasil #' . $runId],
            'run' => $run,
            'summary' => $summary,
            'testingRows' => $testingRows,
            'forecastRows' => $forecastRows,
            'snapshot' => $snapshot,
        ]);
    }
}

