<?php

declare(strict_types=1);

abstract class Model
{
    protected PDO $db;
    protected bool $isPgsql;

    public function __construct()
    {
        $this->db = Database::getInstance();
        $this->isPgsql = Database::isPgsql();
    }

    protected function periodYmExpr(string $column): string
    {
        return $this->isPgsql
            ? "TO_CHAR({$column}, 'YYYY-MM')"
            : "DATE_FORMAT({$column}, '%Y-%m')";
    }

    protected function likeOp(): string
    {
        return $this->isPgsql ? 'ILIKE' : 'LIKE';
    }

    protected function insertAndGetId(string $sql, array $params, string $pkColumn): int
    {
        if ($this->isPgsql) {
            $stmt = $this->db->prepare($sql . " RETURNING {$pkColumn}");
            $stmt->execute($params);
            return (int) $stmt->fetchColumn();
        }

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return (int) $this->db->lastInsertId();
    }
}
