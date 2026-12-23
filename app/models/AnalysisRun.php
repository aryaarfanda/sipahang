<?php

declare(strict_types=1);

class AnalysisRun extends Model
{
    public function create(array $data): int
    {
        return $this->insertAndGetId(
            'INSERT INTO tb_analysis_runs
                (id_user, id_komoditas, jenis_analisis, periode_mulai, periode_akhir,
                 jumlah_observasi, parameter, dataset_hash, status, waktu_mulai)
             VALUES
                (:id_user, :id_komoditas, :jenis_analisis, :periode_mulai, :periode_akhir,
                 :jumlah_observasi, :parameter, :dataset_hash, :status, CURRENT_TIMESTAMP)',
            [
                'id_user' => $data['id_user'],
                'id_komoditas' => $data['id_komoditas'],
                'jenis_analisis' => $data['jenis_analisis'],
                'periode_mulai' => $data['periode_mulai'],
                'periode_akhir' => $data['periode_akhir'],
                'jumlah_observasi' => $data['jumlah_observasi'],
                'parameter' => json_encode($data['parameter'] ?? [], JSON_UNESCAPED_UNICODE),
                'dataset_hash' => $data['dataset_hash'],
                'status' => $data['status'] ?? 'processing',
            ],
            'id_run'
        );
    }

    public function markSuccess(int $runId): void
    {
        $stmt = $this->db->prepare(
            "UPDATE tb_analysis_runs SET status = 'success', pesan_error = NULL, waktu_selesai = CURRENT_TIMESTAMP WHERE id_run = :id"
        );
        $stmt->execute(['id' => $runId]);
    }

    public function markFailed(int $runId, string $error): void
    {
        $stmt = $this->db->prepare(
            "UPDATE tb_analysis_runs SET status = 'failed', pesan_error = :err, waktu_selesai = CURRENT_TIMESTAMP WHERE id_run = :id"
        );
        $stmt->execute(['err' => mb_substr($error, 0, 2000), 'id' => $runId]);
    }

    public function saveSnapshot(int $runId, array $rows): void
    {
        $stmt = $this->db->prepare(
            'INSERT INTO tb_analysis_dataset (id_run, periode, nilai_inflasi, harga_solar, harga_aktual)
             VALUES (:id_run, :periode, :nilai_inflasi, :harga_solar, :harga_aktual)'
        );
        foreach ($rows as $row) {
            $stmt->execute([
                'id_run' => $runId,
                'periode' => $row['periode'],
                'nilai_inflasi' => $row['nilai_inflasi'] ?? null,
                'harga_solar' => $row['harga_solar'] ?? null,
                'harga_aktual' => $row['harga_aktual'] ?? null,
            ]);
        }
    }

    public function getSnapshot(int $runId): array
    {
        $stmt = $this->db->prepare('SELECT * FROM tb_analysis_dataset WHERE id_run = :id ORDER BY periode ASC');
        $stmt->execute(['id' => $runId]);
        return $stmt->fetchAll();
    }

    public function findWithMeta(int $runId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT r.*, k.nama_komoditas, k.satuan, u.nama_lengkap
             FROM tb_analysis_runs r
             INNER JOIN tb_komoditas k ON r.id_komoditas = k.id_komoditas
             INNER JOIN tb_users u ON r.id_user = u.id_user
             WHERE r.id_run = :id LIMIT 1'
        );
        $stmt->execute(['id' => $runId]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function all(
        ?string $method = null,
        ?int $commodityId = null,
        ?string $from = null,
        ?string $to = null,
        int $limit = 50,
        int $offset = 0
    ): array {
        [$where, $params] = $this->buildFilter($method, $commodityId, $from, $to);
        $sql = "
            SELECT r.*, k.nama_komoditas, k.satuan, u.nama_lengkap
            FROM tb_analysis_runs r
            INNER JOIN tb_komoditas k ON r.id_komoditas = k.id_komoditas
            INNER JOIN tb_users u ON r.id_user = u.id_user
            {$where}
            ORDER BY r.created_at DESC, r.id_run DESC
            LIMIT :limit OFFSET :offset
        ";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll(?string $method = null, ?int $commodityId = null, ?string $from = null, ?string $to = null): int
    {
        [$where, $params] = $this->buildFilter($method, $commodityId, $from, $to);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM tb_analysis_runs r {$where}");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function recent(int $limit = 6): array
    {
        return $this->all(null, null, null, null, $limit, 0);
    }

    private function buildFilter(?string $method, ?int $commodityId, ?string $from, ?string $to): array
    {
        $clauses = [];
        $params = [];
        if ($method !== null && in_array($method, ['regresi', 'prophet'], true)) {
            $clauses[] = 'r.jenis_analisis = :method';
            $params['method'] = $method;
        }
        if ($commodityId !== null && $commodityId > 0) {
            $clauses[] = 'r.id_komoditas = :cid';
            $params['cid'] = $commodityId;
        }
        if ($from !== null) {
            $clauses[] = 'CAST(r.created_at AS DATE) >= :from';
            $params['from'] = $from;
        }
        if ($to !== null) {
            $clauses[] = 'CAST(r.created_at AS DATE) <= :to';
            $params['to'] = $to;
        }
        return [$clauses ? 'WHERE ' . implode(' AND ', $clauses) : '', $params];
    }
}

