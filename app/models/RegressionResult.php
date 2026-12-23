<?php

declare(strict_types=1);

class RegressionResult extends Model
{
    public function save(int $runId, array $result): int
    {
        return $this->insertAndGetId(
            'INSERT INTO tb_regresi_results
                (id_run, konstanta, koefisien_inflasi, koefisien_solar,
                 nilai_r2, adjusted_r2, nilai_f, p_value_f,
                 nilai_t_inflasi, p_value_inflasi, nilai_t_solar, p_value_solar,
                 diagnostics, interpretasi)
             VALUES
                (:id_run, :konstanta, :koefisien_inflasi, :koefisien_solar,
                 :nilai_r2, :adjusted_r2, :nilai_f, :p_value_f,
                 :nilai_t_inflasi, :p_value_inflasi, :nilai_t_solar, :p_value_solar,
                 :diagnostics, :interpretasi)',
            [
                'id_run' => $runId,
                'konstanta' => $result['konstanta'],
                'koefisien_inflasi' => $result['koefisien_inflasi'],
                'koefisien_solar' => $result['koefisien_solar'],
                'nilai_r2' => $result['nilai_r2'],
                'adjusted_r2' => $result['adjusted_r2'],
                'nilai_f' => $result['nilai_f'],
                'p_value_f' => $result['p_value_f'],
                'nilai_t_inflasi' => $result['nilai_t_inflasi'],
                'p_value_inflasi' => $result['p_value_inflasi'],
                'nilai_t_solar' => $result['nilai_t_solar'],
                'p_value_solar' => $result['p_value_solar'],
                'diagnostics' => json_encode($result['diagnostics'] ?? [], JSON_UNESCAPED_UNICODE),
                'interpretasi' => $result['interpretasi'] ?? '',
            ],
            'id_regresi'
        );
    }

    public function findByRunId(int $runId): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tb_regresi_results WHERE id_run = :id LIMIT 1');
        $stmt->execute(['id' => $runId]);
        $row = $stmt->fetch();
        if (!$row) {
            return null;
        }
        $row['diagnostics'] = $row['diagnostics'] ? json_decode((string) $row['diagnostics'], true) : [];
        return $row;
    }

    public function recentRuns(int $limit = 10): array
    {
        $stmt = $this->db->prepare(
            "SELECT r.*, k.nama_komoditas, k.satuan, rr.nilai_r2, rr.adjusted_r2, rr.p_value_f
             FROM tb_analysis_runs r
             INNER JOIN tb_komoditas k ON r.id_komoditas = k.id_komoditas
             LEFT JOIN tb_regresi_results rr ON r.id_run = rr.id_run
             WHERE r.jenis_analisis = 'regresi'
             ORDER BY r.created_at DESC, r.id_run DESC
             LIMIT :limit"
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}

