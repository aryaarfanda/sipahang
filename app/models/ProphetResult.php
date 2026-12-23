<?php

declare(strict_types=1);

class ProphetResult extends Model
{
    public function saveSummary(int $runId, array $summary): int
    {
        return $this->insertAndGetId(
            'INSERT INTO tb_prophet_results
                (id_run, mae, rmse, mape, kategori_akurasi,
                 training_start, training_end, testing_start, testing_end,
                 forecast_period, interpretasi)
             VALUES
                (:id_run, :mae, :rmse, :mape, :kategori_akurasi,
                 :training_start, :training_end, :testing_start, :testing_end,
                 :forecast_period, :interpretasi)',
            [
                'id_run' => $runId,
                'mae' => $summary['mae'],
                'rmse' => $summary['rmse'],
                'mape' => $summary['mape'],
                'kategori_akurasi' => $summary['kategori_akurasi'] ?? null,
                'training_start' => $summary['training_start'] ?? null,
                'training_end' => $summary['training_end'] ?? null,
                'testing_start' => $summary['testing_start'] ?? null,
                'testing_end' => $summary['testing_end'] ?? null,
                'forecast_period' => (int) $summary['forecast_period'],
                'interpretasi' => $summary['interpretasi'] ?? '',
            ],
            'id_prophet'
        );
    }

    public function saveForecastRows(int $prophetId, array $rows, string $tipe = 'forecast'): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO tb_prophet_forecasts
                (id_prophet, tipe, periode, harga_aktual, harga_prediksi, batas_bawah, batas_atas, trend, musiman)
             VALUES
                (:id_prophet, :tipe, :periode, :harga_aktual, :harga_prediksi, :batas_bawah, :batas_atas, :trend, :musiman)'
        );
        foreach ($rows as $row) {
            $stmt->execute([
                'id_prophet' => $prophetId,
                'tipe' => $tipe,
                'periode' => $row['periode'],
                'harga_aktual' => $row['harga_aktual'] ?? null,
                'harga_prediksi' => $row['harga_prediksi'],
                'batas_bawah' => $row['batas_bawah'] ?? null,
                'batas_atas' => $row['batas_atas'] ?? null,
                'trend' => $row['trend'] ?? null,
                'musiman' => $row['musiman'] ?? null,
            ]);
        }
    }

    public function findByRunId(int $runId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tb_prophet_results WHERE id_run = :id LIMIT 1');
        $stmt->execute(['id' => $runId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function getForecastRows(int $prophetId, ?string $tipe = null): array
    {
        if ($tipe !== null) {
            $stmt = $this->db->prepare(
                'SELECT * FROM tb_prophet_forecasts WHERE id_prophet = :pid AND tipe = :tipe ORDER BY periode ASC'
            );
            $stmt->execute(['pid' => $prophetId, 'tipe' => $tipe]);
        } else {
            $stmt = $this->db->prepare(
                'SELECT * FROM tb_prophet_forecasts WHERE id_prophet = :pid ORDER BY tipe ASC, periode ASC'
            );
            $stmt->execute(['pid' => $prophetId]);
        }
        return $stmt->fetchAll();
    }

    public function latestSuccessful(): ?array
    {
        $sql = "
            SELECT p.*, r.id_komoditas, r.created_at AS run_at, r.jumlah_observasi, k.nama_komoditas, k.satuan
            FROM tb_prophet_results p
            INNER JOIN tb_analysis_runs r ON p.id_run = r.id_run
            INNER JOIN tb_komoditas k ON r.id_komoditas = k.id_komoditas
            WHERE r.status = 'success'
            ORDER BY r.created_at DESC, r.id_run DESC
            LIMIT 1
        ";
        $row = $this->db->query($sql)->fetch();
        if (!$row) {
            return null;
        }
        $row['forecasts'] = $this->getForecastRows((int) $row['id_prophet'], 'forecast');
        return $row;
    }

    public function recentRuns(int $limit = 10): array
    {
        $stmt = $this->db->prepare(
            "SELECT r.*, k.nama_komoditas, k.satuan, p.mae, p.rmse, p.mape, p.kategori_akurasi, p.forecast_period
             FROM tb_analysis_runs r
             INNER JOIN tb_komoditas k ON r.id_komoditas = k.id_komoditas
             LEFT JOIN tb_prophet_results p ON r.id_run = p.id_run
             WHERE r.jenis_analisis = 'prophet'
             ORDER BY r.created_at DESC, r.id_run DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

