<?php

declare(strict_types=1);

class Solar extends Model
{
    public function all(string $search = '', ?string $from = null, ?string $to = null, int $limit = 50, int $offset = 0): array
    {
        [$where, $params] = $this->buildFilter($search, $from, $to);
        $sql = "SELECT * FROM tb_solar {$where} ORDER BY periode DESC, jenis_bbm ASC LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        foreach ($params as $k => $v) {
            $stmt->bindValue(':' . $k, $v);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll(string $search = '', ?string $from = null, ?string $to = null): int
    {
        [$where, $params] = $this->buildFilter($search, $from, $to);
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM tb_solar {$where}");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function getSeries(string $jenisBbm = 'Solar', int $limit = 24): array
    {
        $stmt = $this->db->prepare(
            'SELECT periode, harga, jenis_bbm
             FROM (
                 SELECT periode, harga, jenis_bbm
                 FROM tb_solar
                 WHERE jenis_bbm = :jenis
                 ORDER BY periode DESC
                 LIMIT :limit
             ) t
             ORDER BY periode ASC'
        );
        $stmt->bindValue(':jenis', $jenisBbm);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function latest(?string $jenisBbm = null): ?array
    {
        if ($jenisBbm !== null && $jenisBbm !== '') {
            $stmt = $this->db->prepare('SELECT * FROM tb_solar WHERE jenis_bbm = :j ORDER BY periode DESC LIMIT 1');
            $stmt->execute(['j' => $jenisBbm]);
            $row = $stmt->fetch();
            if ($row) {
                return $row;
            }
        }
        $row = $this->db->query('SELECT * FROM tb_solar ORDER BY periode DESC LIMIT 1')->fetch();
        return $row ?: null;
    }

    public function distinctTypes(): array
    {
        return $this->db->query('SELECT DISTINCT jenis_bbm FROM tb_solar ORDER BY jenis_bbm ASC')->fetchAll(PDO::FETCH_COLUMN);
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tb_solar WHERE id_solar = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function existsByPeriodeAndType(string $periode, string $jenis, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare(
                'SELECT 1 FROM tb_solar WHERE periode = :p AND jenis_bbm = :j AND id_solar != :id LIMIT 1'
            );
            $stmt->execute(['p' => $periode, 'j' => $jenis, 'id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare(
                'SELECT 1 FROM tb_solar WHERE periode = :p AND jenis_bbm = :j LIMIT 1'
            );
            $stmt->execute(['p' => $periode, 'j' => $jenis]);
        }
        return (bool) $stmt->fetchColumn();
    }

    public function create(string $periode, string $jenis, float $harga, string $sumber): int
    {
        return $this->insertAndGetId(
            'INSERT INTO tb_solar (periode, jenis_bbm, harga, sumber_data) VALUES (:p, :j, :h, :s)',
            ['p' => $periode, 'j' => $jenis, 'h' => $harga, 's' => $sumber],
            'id_solar'
        );
    }

    public function update(int $id, string $periode, string $jenis, float $harga, string $sumber): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE tb_solar SET periode = :p, jenis_bbm = :j, harga = :h, sumber_data = :s WHERE id_solar = :id'
        );
        return $stmt->execute(['p' => $periode, 'j' => $jenis, 'h' => $harga, 's' => $sumber, 'id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tb_solar WHERE id_solar = :id');
        return $stmt->execute(['id' => $id]);
    }

    private function buildFilter(string $search, ?string $from, ?string $to): array
    {
        $clauses = [];
        $params = [];
        if ($search !== '') {
            $like = $this->likeOp();
            $ym = $this->periodYmExpr('periode');
            $clauses[] = "(jenis_bbm {$like} :q OR sumber_data {$like} :q2 OR {$ym} {$like} :q3)";
            $params['q'] = '%' . $search . '%';
            $params['q2'] = '%' . $search . '%';
            $params['q3'] = '%' . $search . '%';
        }
        if ($from !== null) {
            $clauses[] = 'periode >= :from';
            $params['from'] = $from;
        }
        if ($to !== null) {
            $clauses[] = 'periode <= :to';
            $params['to'] = $to;
        }
        return [$clauses ? 'WHERE ' . implode(' AND ', $clauses) : '', $params];
    }
}

