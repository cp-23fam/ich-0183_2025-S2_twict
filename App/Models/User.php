<?php

declare(strict_types=1);

namespace App\Models;

use \Core\Model;
use PDO;

class User extends Model
{
    protected const QUERY_SELECT = <<< SQL
        SELECT *
        FROM (
            SELECT `id`, `firstname`, `lastname`, `mailAddress`, `password`, `createdAt`, `updatedAt`
            FROM `users`
        ) AS `users`
        SQL;

    public static function getAll(): array
    {
        $db = static::getDB();

        $models = $db
            ->query(self::QUERY_SELECT)
            ->fetchAll();

        return $models;
    }

    public static function find(int $id): ?array
    {
        $db = static::getDB();

        $model = $db
            ->query(self::QUERY_SELECT . <<< SQL
                WHERE `id` = {$id}
                LIMIT 1;
            SQL)
            ->fetch() ?: null;

        return $model;
    }

    public static function add(array $model): bool
    {
        $db = static::getDB();

        $query = $db
            ->prepare(<<< SQL
                INSERT INTO `users`
                    (`firstname`, `lastname`, `mailAddress`, `password`)
                VALUES
                    (:firstname, :lastname, :mailAddress, :password);
                SQL);

        $query->bindParam("firstname", $model['firstname'], PDO::PARAM_STR);
        $query->bindParam("lastname", $model['lastname'], PDO::PARAM_STR);
        $query->bindParam("mailAddress", $model['mailAddress'], PDO::PARAM_STR);
        $query->bindParam("password", $model['password'], PDO::PARAM_STR);

        $success = $query
            ->execute();

        return $success;
    }

    public static function update(array $model): bool
    {
        $db = static::getDB();

        $success = $db
            ->prepare(<<< SQL
                UPDATE `users` SET
                    `firstname` = '{$model['firstname']}',
                    `lastname` = '{$model['lastname']}',
                    `mailAddress` = '{$model['mailAddress']}',
                    `password` = '{$model['password']}',
                    `updatedAt` = CURRENT_TIMESTAMP
                WHERE `id` = {$model['id']}
                LIMIT 1;
                SQL)
            ->execute();

        return $success;
    }

    public static function remove(array $model): bool
    {
        $db = static::getDB();

        $query = $db->prepare(<<< SQL
                DELETE FROM `users`
                WHERE `id` = :id
                LIMIT 1;
                SQL);

        $query->bindParam("id", $model['id'], PDO::PARAM_INT);

        $success = $query->execute();

        return $success;
    }

    public static function findByMailAddress(string $mailAddress): ?array
    {
        $db = static::getDB();

        $model = $db
            ->query(self::QUERY_SELECT . <<< SQL
                WHERE `mailAddress`= '{$mailAddress}'
                LIMIT 1;
                SQL)
            ->fetch() ?: null;

        return $model;
    }

    public static function findByMailAddressAndPassword(string $mailAddress, string $password): ?array
    {
        $db = static::getDB();

        $query = $db->prepare(self::QUERY_SELECT . "WHERE `mailAddress`= :mail AND `password`= :passwd LIMIT 1");
        $query->bindParam("mail", $mailAddress, PDO::PARAM_STR);
        $query->bindParam("passwd", $password, PDO::PARAM_STR);

        $model = $query->execute() ?: null;

        return $model;
    }
}
