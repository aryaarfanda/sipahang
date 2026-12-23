<?php

declare(strict_types=1);

class Inflation extends Model
{
    public function all(string $search = '', ?string $from = null, ?string $to = null, int $limit = 50, int $offset = 0): array
    {
        [$where, $params] = $this->buildFilter($search, $from, $to);
        $sql = "SELECT * FROM tb_inflasi {$where} ORDER BY periode DESC LIMIT :limit OFFSET :offset";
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
        $stmt = $this->db->prepare("SELECT COUNT(*) FROM tb_inflasi {$where}");
        $stmt->execute($params);
        return (int) $stmt->fetchColumn();
    }

    public function getSeries(int $limit = 24): array
    {
        $stmt = $this->db->prepare(
            'SELECT periode, nilai_inflasi, sumber_data
             FROM (SELECT periode, nilai_inflasi, sumber_data FROM tb_inflasi ORDER BY periode DESC LIMIT :limit) t
             ORDER BY periode ASC'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function latest(): ?array
    {
        $row = $this->db->query('SELECT * FROM tb_inflasi ORDER BY periode DESC LIMIT 1')->fetch();
        return $row ?: null;
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tb_inflasi WHERE id_inflasi = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function existsByPeriode(string $periode, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT 1 FROM tb_inflasi WHERE periode = :p AND id_inflasi != :id LIMIT 1');
            $stmt->execute(['p' => $periode, 'id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT 1 FROM tb_inflasi WHERE periode = :p LIMIT 1');
            $stmt->execute(['p' => $periode]);
        }
        return (bool) $stmt->fetchColumn();
    }

    public function create(string $periode, float $nilai, string $sumber): int
    {
        return $this->insertAndGetId(
            'INSERT INTO tb_inflasi (periode, nilai_inflasi, sumber_data) VALUES (:p, :v, :s)',
            ['p' => $periode, 'v' => $nilai, 's' => $sumber],
            'id_inflasi'
        );
    }

    public function update(int $id, string $periode, float $nilai, string $sumber): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE tb_inflasi SET periode = :p, nilai_inflasi = :v, sumber_data = :s WHERE id_inflasi = :id'
        );
        return $stmt->execute(['p' => $periode, 'v' => $nilai, 's' => $sumber, 'id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tb_inflasi WHERE id_inflasi = :id');
        return $stmt->execute(['id' => $id]);
    }

    private function buildFilter(string $search, ?string $from, ?string $to): array
    {
        $clauses = [];
        $params = [];
        if ($search !== '') {
            $like = $this->likeOp();
            $ym = $this->periodYmExpr('periode');
            $clauses[] = "(sumber_data {$like} :q OR {$ym} {$like} :q2)";
            $params['q'] = '%' . $search . '%';
            $params['q2'] = '%' . $search . '%';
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

