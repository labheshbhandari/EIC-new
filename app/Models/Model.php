<?php

namespace App\Models;

use App\Core\Database;

abstract class Model
{
    protected static string $table = '';
    protected static string $primaryKey = 'id';

    public static function find(int|string $id): ?array
    {
        return Database::fetch(
            sprintf('SELECT * FROM `%s` WHERE `%s` = :id LIMIT 1', static::$table, static::$primaryKey),
            ['id' => $id]
        );
    }

    public static function all(string $orderBy = '', int $limit = 0): array
    {
        $sql = sprintf('SELECT * FROM `%s`', static::$table);
        if ($orderBy) $sql .= ' ORDER BY ' . $orderBy;
        if ($limit > 0) $sql .= ' LIMIT ' . $limit;
        return Database::fetchAll($sql);
    }

    public static function where(string $column, mixed $value, string $orderBy = '', int $limit = 0): array
    {
        $sql = sprintf('SELECT * FROM `%s` WHERE `%s` = :v', static::$table, $column);
        if ($orderBy) $sql .= ' ORDER BY ' . $orderBy;
        if ($limit > 0) $sql .= ' LIMIT ' . $limit;
        return Database::fetchAll($sql, ['v' => $value]);
    }

    public static function count(string $where = '', array $params = []): int
    {
        $sql = sprintf('SELECT COUNT(*) FROM `%s`', static::$table);
        if ($where) $sql .= ' WHERE ' . $where;
        return (int) Database::fetchColumn($sql, $params);
    }

    public static function create(array $data): int
    {
        return Database::insert(static::$table, $data);
    }

    public static function update(int|string $id, array $data): int
    {
        return Database::update(static::$table, $data,
            sprintf('`%s` = :id', static::$primaryKey),
            ['id' => $id]);
    }

    public static function destroy(int|string $id): int
    {
        return Database::delete(static::$table,
            sprintf('`%s` = :id', static::$primaryKey),
            ['id' => $id]);
    }
}
