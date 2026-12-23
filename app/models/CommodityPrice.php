<?php

declare(strict_types=1);

class CommodityPrice extends Model
{
    public function all(
        ?int $commodityId = null,
        string $search = '',
        ?string $from = null,
        ?string $to = null,
        int $limit = 50,
        int $offset = 0
    ): array {
        [$where, $params] = $this->buildFilter($commodityId, $search, $from, $to);
        $sql = "
            SELECT h.*, k.nama_komoditas, k.satuan
            FROM tb_harga_pokok h
            INNER JOIN tb_komoditas k ON h.id_komoditas = k.id_komoditas
            {$where}
            ORDER BY h.periode DESC, k.id_komoditas ASC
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

    public function countAll(?int $commodityId = null, string $search = '', ?string $from = null, ?string $to = null): int
    {
        [$where, $params] = $this->buildFilter($commodityId, $search, $from, $to);
        $sql = "
            SELECT COUNT(*)
            FROM tb_harga_pokok h
            INNER JOIN tb_komoditas k ON h.id_komoditas = k.id_komoditas
            {$where}
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function getSeriesByCommodity(int $commodityId, ?string $from = null, ?string $to = null): array
    {
        $clauses = ['id_komoditas = :cid'];
        $params = ['cid' => $commodityId];
        if ($from !== null) {
            $clauses[] = 'periode >= :from';
            $params['from'] = $from;
        }
        if ($to !== null) {
            $clauses[] = 'periode <= :to';
            $params['to'] = $to;
        }
        $sql = 'SELECT periode, harga, sumber_data FROM tb_harga_pokok WHERE ' . implode(' AND ', $clauses) . ' ORDER BY periode ASC';
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    /**
     * Join harga komoditas, inflasi, dan solar berdasarkan periode yang sama
     * dengan filter jenis_bbm eksplisit agar tidak terjadi duplikasi baris.
     */
    public function getJoinedRegressionDataset(int $commodityId, string $jenisBbm, ?string $from = null, ?string $to = null): array
    {
        $clauses = ['h.id_komoditas = :cid', 's.jenis_bbm = :jenis'];
        $params = ['cid' => $commodityId, 'jenis' => $jenisBbm];
        if ($from !== null) {
            $clauses[] = 'h.periode >= :from';
            $params['from'] = $from;
        }
        if ($to !== null) {
            $clauses[] = 'h.periode <= :to';
            $params['to'] = $to;
        }

        $sql = "
            SELECT
                h.periode,
                i.nilai_inflasi,
                s.harga AS harga_solar,
                h.harga AS harga_aktual
            FROM tb_harga_pokok h
            INNER JOIN tb_inflasi i ON h.periode = i.periode
            INNER JOIN tb_solar s ON h.periode = s.periode
            WHERE " . implode(' AND ', $clauses) . "
            ORDER BY h.periode ASC
        ";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getDashboardChartData(?int $commodityId = null, int $maxPeriods = 24): array
    {
        $sqlPeriods = 'SELECT DISTINCT periode FROM tb_harga_pokok ORDER BY periode DESC LIMIT :lim';
        $stP = $this->db->prepare($sqlPeriods);
        $stP->bindValue(':lim', $maxPeriods, PDO::PARAM_INT);
        $stP->execute();
        $periods = array_reverse($stP->fetchAll(PDO::FETCH_COLUMN));

        if (empty($periods)) {
            return ['labels' => [], 'datasets' => []];
        }

        $placeholders = implode(',', array_fill(0, count($periods), '?'));
        $params = $periods;

        $sql = "
            SELECT h.id_komoditas, k.nama_komoditas, k.satuan, h.periode, h.harga
            FROM tb_harga_pokok h
            INNER JOIN tb_komoditas k ON h.id_komoditas = k.id_komoditas
            WHERE h.periode IN ({$placeholders})
        ";
        if ($commodityId !== null) {
            $sql .= ' AND h.id_komoditas = ?';
            $params[] = $commodityId;
        }
        $sql .= ' ORDER BY h.id_komoditas ASC, h.periode ASC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $grouped = [];
        foreach ($rows as $r) {
            $cid = (int) $r['id_komoditas'];
            if (!isset($grouped[$cid])) {
                $grouped[$cid] = [
                    'id_komoditas' => $cid,
                    'label' => $r['nama_komoditas'],
                    'satuan' => $r['satuan'],
                    'color' => commodity_color($cid),
                    'map' => [],
                ];
            }
            $grouped[$cid]['map'][$r['periode']] = (float) $r['harga'];
        }

        $datasets = [];
        foreach ($grouped as $g) {
            $dataPoints = [];
            foreach ($periods as $p) {
                $dataPoints[] = $g['map'][$p] ?? null;
            }
            $datasets[] = [
                'label' => $g['label'],
                'satuan' => $g['satuan'],
                'borderColor' => $g['color'],
                'backgroundColor' => $g['color'],
                'data' => $dataPoints,
            ];
        }

        return [
            'labels' => array_map('format_periode_short', $periods),
            'raw_periods' => $periods,
            'datasets' => $datasets,
        ];
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tb_harga_pokok WHERE id_harga = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function existsByCommodityAndPeriode(int $commodityId, string $periode, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare(
                'SELECT 1 FROM tb_harga_pokok WHERE id_komoditas = :k AND periode = :p AND id_harga != :id LIMIT 1'
            );
            $stmt->execute(['k' => $commodityId, 'p' => $periode, 'id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare(
                'SELECT 1 FROM tb_harga_pokok WHERE id_komoditas = :k AND periode = :p LIMIT 1'
            );
            $stmt->execute(['k' => $commodityId, 'p' => $periode]);
        }
        return (bool) $stmt->fetchColumn();
    }

    public function create(int $commodityId, string $periode, float $harga, string $sumber): int
    {
        return $this->insertAndGetId(
            'INSERT INTO tb_harga_pokok (id_komoditas, periode, harga, sumber_data) VALUES (:k, :p, :h, :s)',
            ['k' => $commodityId, 'p' => $periode, 'h' => $harga, 's' => $sumber],
            'id_harga'
        );
    }

    public function update(int $id, int $commodityId, string $periode, float $harga, string $sumber): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE tb_harga_pokok SET id_komoditas = :k, periode = :p, harga = :h, sumber_data = :s WHERE id_harga = :id'
        );
        return $stmt->execute(['k' => $commodityId, 'p' => $periode, 'h' => $harga, 's' => $sumber, 'id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tb_harga_pokok WHERE id_harga = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function countSimulationRows(): int
    {
        return (int) $this->db->query("SELECT COUNT(*) FROM tb_harga_pokok WHERE sumber_data LIKE '[SIMULASI]%'")->fetchColumn();
    }

    public function clearSimulationRows(): int
    {
        $stmt = $this->db->prepare("DELETE FROM tb_harga_pokok WHERE sumber_data LIKE '[SIMULASI]%'");
        $stmt->execute();
        return $stmt->rowCount();
    }

    public function upsert(int $commodityId, string $periode, float $harga, string $sumber): bool
    {
        if ($this->isPgsql) {
            $sql = 'INSERT INTO tb_harga_pokok (id_komoditas, periode, harga, sumber_data)
                    VALUES (:k, :p, :h, :s)
                    ON CONFLICT (id_komoditas, periode)
                    DO UPDATE SET harga = EXCLUDED.harga, sumber_data = EXCLUDED.sumber_data';
        } else {
            $sql = 'INSERT INTO tb_harga_pokok (id_komoditas, periode, harga, sumber_data)
                    VALUES (:k, :p, :h, :s)
                    ON DUPLICATE KEY UPDATE harga = VALUES(harga), sumber_data = VALUES(sumber_data)';
        }
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['k' => $commodityId, 'p' => $periode, 'h' => $harga, 's' => $sumber]);
    }

    private function buildFilter(?int $commodityId, string $search, ?string $from, ?string $to): array
    {
        $clauses = [];
        $params = [];
        if ($commodityId !== null && $commodityId > 0) {
            $clauses[] = 'h.id_komoditas = :cid';
            $params['cid'] = $commodityId;
        }
        if ($search !== '') {
            $like = $this->likeOp();
            $ym = $this->periodYmExpr('h.periode');
            $clauses[] = "(k.nama_komoditas {$like} :q OR h.sumber_data {$like} :q2 OR {$ym} {$like} :q3)";
            $params['q'] = '%' . $search . '%';
            $params['q2'] = '%' . $search . '%';
            $params['q3'] = '%' . $search . '%';
        }
        if ($from !== null) {
            $clauses[] = 'h.periode >= :from';
            $params['from'] = $from;
        }
        if ($to !== null) {
            $clauses[] = 'h.periode <= :to';
            $params['to'] = $to;
        }
        return [$clauses ? 'WHERE ' . implode(' AND ', $clauses) : '', $params];
    }
}

