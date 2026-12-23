<?php

declare(strict_types=1);

class RegressionService
{
    public function execute(
        int $userId,
        int $commodityId,
        string $jenisBbm,
        ?string $from = null,
        ?string $to = null
    ): int {
        $cfg = require dirname(__DIR__, 2) . '/config/app.php';
        $alpha = (float) $cfg['research']['regression_alpha'];
        $minObs = (int) $cfg['research']['min_regression_obs'];

        $commodityModel = new Commodity();
        $commodity = $commodityModel->find($commodityId);
        if (!$commodity) {
            throw new RuntimeException('Komoditas tidak ditemukan.');
        }

        $datasetSvc = new DatasetService();
        $ds = $datasetSvc->buildRegressionDataset($commodityId, $jenisBbm, $from, $to);

        if ($ds['count'] < $minObs) {
            throw new RuntimeException(
                "Data berpasangan (inflasi, Solar '{$jenisBbm}', dan harga {$commodity['nama_komoditas']}) tidak mencukupi: "
                . "ditemukan {$ds['count']} bulan (minimum {$minObs} bulan)."
            );
        }

        $db = Database::getInstance();
        $runModel = new AnalysisRun();
        $regModel = new RegressionResult();

        $runId = $runModel->create([
            'id_user' => $userId,
            'id_komoditas' => $commodityId,
            'jenis_analisis' => 'regresi',
            'periode_mulai' => $ds['periode_mulai'],
            'periode_akhir' => $ds['periode_akhir'],
            'jumlah_observasi' => $ds['count'],
            'parameter' => [
                'jenis_bbm' => $jenisBbm,
                'alpha' => $alpha,
                'dropped_unmatched_periods' => $ds['dropped'],
            ],
            'dataset_hash' => $ds['hash'],
            'status' => 'processing',
        ]);

        try {
            $runModel->saveSnapshot($runId, $ds['rows']);

            $py = new PythonService();
            $res = $py->runRegression([
                'commodity_name' => $commodity['nama_komoditas'],
                'alpha' => $alpha,
                'min_obs' => $minObs,
                'dataset' => $ds['rows'],
            ]);

            $db->beginTransaction();
            $regModel->save($runId, $res['data']);
            $runModel->markSuccess($runId);
            $db->commit();

            app_log('INFO', 'Analisis regresi berhasil', [
                'id_run' => $runId,
                'id_komoditas' => $commodityId,
                'n' => $ds['count'],
            ]);

            return $runId;
        } catch (Throwable $e) {
            if ($db->inTransaction()) {
                $db->rollBack();
            }
            $runModel->markFailed($runId, $e->getMessage());
            app_log('ERROR', 'Analisis regresi gagal', ['id_run' => $runId, 'error' => $e->getMessage()]);
            throw $e;
        }
    }
}

