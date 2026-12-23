<?php

declare(strict_types=1);

class Commodity extends Model
{
    public function allWithStats(): array
    {
        $sql = "
            SELECT
                k.*,
                (SELECT COUNT(*) FROM tb_harga_pokok h WHERE h.id_komoditas = k.id_komoditas) AS total_data,
                (SELECT h2.harga FROM tb_harga_pokok h2 WHERE h2.id_komoditas = k.id_komoditas ORDER BY h2.periode DESC LIMIT 1) AS harga_terbaru,
                (SELECT h3.periode FROM tb_harga_pokok h3 WHERE h3.id_komoditas = k.id_komoditas ORDER BY h3.periode DESC LIMIT 1) AS periode_terbaru,
                (SELECT COUNT(*) FROM tb_analysis_runs r WHERE r.id_komoditas = k.id_komoditas) AS total_runs
            FROM tb_komoditas k
            ORDER BY k.id_komoditas ASC
        ";
        return $this->db->query($sql)->fetchAll();
    }

    public function active(): array
    {
        return $this->db->query("SELECT * FROM tb_komoditas WHERE status = 'aktif' ORDER BY id_komoditas ASC")->fetchAll();
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM tb_komoditas')->fetchColumn();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM tb_komoditas WHERE id_komoditas = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetch();
        return $row ?: null;
    }

    public function existsByName(string $name, ?int $excludeId = null): bool
    {
        if ($excludeId !== null) {
            $stmt = $this->db->prepare('SELECT 1 FROM tb_komoditas WHERE nama_komoditas = :n AND id_komoditas != :id LIMIT 1');
            $stmt->execute(['n' => $name, 'id' => $excludeId]);
        } else {
            $stmt = $this->db->prepare('SELECT 1 FROM tb_komoditas WHERE nama_komoditas = :n LIMIT 1');
            $stmt->execute(['n' => $name]);
        }
        return (bool) $stmt->fetchColumn();
    }

    public function hasRelations(int $id): bool
    {
        $s1 = $this->db->prepare('SELECT 1 FROM tb_harga_pokok WHERE id_komoditas = :id LIMIT 1');
        $s1->execute(['id' => $id]);
        if ($s1->fetchColumn()) {
            return true;
        }
        $s2 = $this->db->prepare('SELECT 1 FROM tb_analysis_runs WHERE id_komoditas = :id LIMIT 1');
        $s2->execute(['id' => $id]);
        return (bool) $s2->fetchColumn();
    }

    public function create(string $nama, string $satuan, string $deskripsi, string $status): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO tb_komoditas (nama_komoditas, satuan, deskripsi, status) VALUES (:n, :s, :d, :st)'
        );
        $stmt->execute(['n' => $nama, 's' => $satuan, 'd' => $deskripsi, 'st' => $status]);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, string $nama, string $satuan, string $deskripsi, string $status): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE tb_komoditas SET nama_komoditas = :n, satuan = :s, deskripsi = :d, status = :st WHERE id_komoditas = :id'
        );
        return $stmt->execute(['n' => $nama, 's' => $satuan, 'd' => $deskripsi, 'st' => $status, 'id' => $id]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tb_komoditas WHERE id_komoditas = :id');
        return $stmt->execute(['id' => $id]);
    }
}

