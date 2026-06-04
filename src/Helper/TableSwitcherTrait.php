<?php

namespace Flyokai\Indexer\Helper;

use Laminas\Db\Sql\Sql;

trait TableSwitcherTrait
{
    protected function createTempTable(Sql $sql, string $tableName): string
    {
        $tmpTableName = $tableName . bin2hex(random_bytes(8));
        $sql->getAdapter()->query(sprintf(
            'create table %s like %s',
            $tmpTableName,
            $tableName,
        ))->execute();
        return $tmpTableName;
    }

    protected function switchTables(Sql $sql, string $tableName, string $tempTableName): void
    {
        $dropTableName = $tableName . bin2hex(random_bytes(8));
        $sql->getAdapter()->query(sprintf(
            "rename table %s to %s",
            $tableName,
            $dropTableName
        ))->execute();
        $sql->getAdapter()->query(sprintf(
            "rename table %s to %s",
            $tempTableName,
            $tableName
        ))->execute();
        $sql->getAdapter()->query(sprintf(
            "drop table %s",
            $dropTableName
        ))->execute();
    }
}
