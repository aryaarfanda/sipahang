<?php

declare(strict_types=1);

class ForecastService
{
    public function execute(
        int $userId,
        int $commodityId,
        int $forecastPeriod = 6,
        ?float $trainRatio = null
    ): int {
        $cfg = require dirname(__DIR__, 2) . '/config/app.php';
        $minObs = (int) $cfg['research']['min_prophet_obs'];
        $ratio = $trainRatio ?? (float) $cfg['research']['default_train_ratio'];

        if ($forecastPeriod < 1 || $forecastPeriod > 36) {
            throw new RuntimeException('Jumlah bulan prediksi harus antara 1 sampai 36 bulan.');
        }

        $commodityModel = new Commodity();
        $commodity = $commodityModel->find($commodityId);
        if (!$commodity) {
            throw new RuntimeException('Komoditas tidak ditemukan.');
        }

        $datasetSvc = new DatasetService();
        $ds = $datasetSvc->buildProphetDataset($commodityId);

        if ($ds['count'] < $minObs) {
            throw new RuntimeException(
                "Data historis harga {$commodity['nama_komoditas']} tidak mencukupi untuk Prophet: "
                . "ditemukan {$ds['count']} bulan (minimum {$minObs} bulan)."
            );
        }

        $db = Database::getInstance();
        $runModel = new AnalysisRun();
        $prophetModel = new ProphetResult();

        $runId = $runModel->create([
            'id_user' => $userId,
            'id_komoditas' => $commodityId,
            'jenis_analisis' => 'prophet',
            'periode_mulai' => $ds['periode_mulai'],
            'periode_akhir' => $ds['periode_akhir'],
            'jumlah_observasi' => $ds['count'],
            'parameter' => [
                'forecast_period' => $forecastPeriod,
                'train_ratio' => $ratio,
                'seasonality_mode' => 'additive',
            ],
            'dataset_hash' => $ds['hash'],
            'status' => 'processing',
        ]);

        try {
            $runModel->saveSnapshot($runId, $ds['rows']);

            $py = new PythonService();
            $res = $py->runProphet([
                'commodity_name' => $commodity['nama_komoditas'],
                'forecast_period' => $forecastPeriod,
                'train_ratio' => $ratio,
                'min_obs' => $minObs,
                'dataset' => $ds['rows'],
            ]);

            $data = $res['data'];

            $db->beginTransaction();
            $prophetId = $prophetModel->saveSummary($runId, $data);
            if (!empty($data['testing_rows'])) {
                $prophetModel->saveForecastRows($prophetId, $data['testing_rows'], 'testing');
            }
            if (!empty($data['forecast_rows'])) {
                $prophetModel->saveForecastRows($prophetId, $data['forecast_rows'], 'forecast');
            }
            $runModel->markSuccess($runId);
            $db->commit();

            app_log('INFO', 'Prediksi Prophet berhasil', [
                'id_run' => $runId,
                'id_komoditas' => $commodityId,
                'forecast_period' => $forecastPeriod,
            ]);

            return $runId;
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $runModel->markFailed($runId, $e->getMessage());
            app_log('ERROR', 'Prediksi Prophet gagal', ['id_run' => $runId, 'error' => $e->getMessage()]);
            throw $e;
        }
    }
}

