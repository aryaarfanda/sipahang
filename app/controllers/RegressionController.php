<?php

declare(strict_types=1);

class RegressionController extends Controller
{
    public function index(): void
    {
        Auth::requireAuth();

        $cfg = require dirname(__DIR__, 2) . '/config/app.php';
        $commodityModel = new Commodity();
        $solarModel = new Solar();
        $regModel = new RegressionResult();
        $pythonSvc = new PythonService();

        $solarTypes = $solarModel->distinctTypes();
        $defaultType = (string) $cfg['research']['default_solar_type'];
        if (!in_array($defaultType, $solarTypes, true)) {
            array_unshift($solarTypes, $defaultType);
        }

        $this->render('regression/index', [
            'pageTitle' => 'Analisis Regresi Linier Berganda',
            'breadcrumb' => ['Pemodelan', 'Analisis Regresi'],
            'commodities' => $commodityModel->active(),
            'solarTypes' => $solarTypes,
            'defaultSolarType' => $defaultType,
            'alpha' => $cfg['research']['regression_alpha'],
            'minObs' => $cfg['research']['min_regression_obs'],
            'recentRuns' => $regModel->recentRuns(10),
            'pythonOnline' => $pythonSvc->health(),
        ]);
    }

    public function run(): void
    {
        Auth::requireAuth();
        Csrf::requireValid();

        $commodityId = (int) ($_POST['id_komoditas'] ?? 0);
        $jenisBbm = trim((string) ($_POST['jenis_bbm'] ?? 'Solar'));
        $from = normalize_periode($_POST['periode_awal'] ?? null);
        $to = normalize_periode($_POST['periode_akhir'] ?? null);

        if ($commodityId <= 0) {
            Flash::set('error', 'Pilih salah satu komoditas terlebih dahulu.');
            $this->redirect('/regresi');
        }
        if ($from !== null && $to !== null && $from > $to) {
            Flash::set('error', 'Periode awal tidak boleh lebih besar dari periode akhir.');
            $this->redirect('/regresi');
        }

        try {
            $svc = new RegressionService();
            $runId = $svc->execute((int) Auth::id(), $commodityId, $jenisBbm !== '' ? $jenisBbm : 'Solar', $from, $to);
            Flash::set('success', 'Analisis Regresi Linier Berganda berhasil dijalankan dan disimpan.');
            $this->redirect('/regresi/hasil/' . $runId);
        } catch (Throwable $e) {
            Flash::set('error', $e->getMessage());
            $this->redirect('/regresi');
        }
    }

    public function show(string $id): void
    {
        Auth::requireAuth();

        $runId = (int) $id;
        $runModel = new AnalysisRun();
        $run = $runModel->findWithMeta($runId);
        if (!$run || $run['jenis_analisis'] !== 'regresi') {
            Flash::set('error', 'Hasil analisis regresi tidak ditemukan.');
            $this->redirect('/regresi');
        }

        $regModel = new RegressionResult();
        $result = $regModel->findByRunId($runId);
        $snapshot = $runModel->getSnapshot($runId);
        $run['parameter'] = $run['parameter'] ? json_decode((string) $run['parameter'], true) : [];

        $this->render('regression/result', [
            'pageTitle' => 'Hasil Analisis Regresi — ' . $run['nama_komoditas'],
            'breadcrumb' => ['Pemodelan', 'Analisis Regresi', 'Hasil #' . $runId],
            'run' => $run,
            'result' => $result,
            'snapshot' => $snapshot,
        ]);
    }
}

