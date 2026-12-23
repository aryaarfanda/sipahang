<?php

declare(strict_types=1);

class DbSessionHandler implements SessionHandlerInterface
{
    private PDO $db;
    private bool $isPgsql;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->isPgsql = Database::isPgsql();
    }

    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function close(): bool
    {
        return true;
    }

    public function read(string $id): string|false
    {
        $stmt = $this->db->prepare('SELECT payload FROM tb_sessions WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);
        $row = $stmt->fetchColumn();
        return $row !== false ? (string) $row : '';
    }

    public function write(string $id, string $data): bool
    {
        $now = time();
        if ($this->isPgsql) {
            $sql = 'INSERT INTO tb_sessions (id, payload, last_activity)
                    VALUES (:id, :payload, :ts)
                    ON CONFLICT (id) DO UPDATE SET payload = EXCLUDED.payload, last_activity = EXCLUDED.last_activity';
        } else {
            $sql = 'INSERT INTO tb_sessions (id, payload, last_activity)
                    VALUES (:id, :payload, :ts)
                    ON DUPLICATE KEY UPDATE payload = VALUES(payload), last_activity = VALUES(last_activity)';
        }
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id, 'payload' => $data, 'ts' => $now]);
    }

    public function destroy(string $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM tb_sessions WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }

    public function gc(int $max_lifetime): int|false
    {
        $cutoff = time() - $max_lifetime;
        $stmt = $this->db->prepare('DELETE FROM tb_sessions WHERE last_activity < :cutoff');
        $stmt->execute(['cutoff' => $cutoff]);
        return $stmt->rowCount();
    }
}
