<?php

namespace Flyokai\Indexer\Setup\Install\Db;

use Laminas\Db\Sql\ExpressionInterface;
use Flyokai\Application\Application\AbortException;
use Flyokai\Application\Setup\AbstractStep;
use Flyokai\Application\Setup\Context;
use Flyokai\Application\DB\Sql\Ddl\Column as MyColumn;
use Flyokai\Indexer\Setup\TableName;
use Laminas\Db\Sql\Ddl;
use Laminas\Db\Sql\Ddl\Column;
use Laminas\Db\Sql\Ddl\Constraint;

class IndexerTables extends AbstractStep
{
    /**
     * @throws AbortException
     */
    protected function _execute(Context $context): void
    {
        $indexerTbl = (new Ddl\CreateTable(TableName::INDEXER->value))
            ->addColumn(new Column\Integer(
                'indexer_id',
                options: ['autoincrement'=>true, 'length'=>10, 'unsigned'=>true]
            ))
            ->addColumn(new Column\Varchar(
                'indexer_code',
                length: 32,
                options: []
            ))
            ->addColumn(new Column\Varchar(
                'status',
                length: 32,
                options: []
            ))
            ->addColumn(new MyColumn\Timestamp(
                'updated',
                default: 'CURRENT_TIMESTAMP()',
                options: ['on_update' => true, 'default_type' => ExpressionInterface::TYPE_LITERAL]
            ))
            ->addConstraint(new Constraint\PrimaryKey('indexer_id'))
            ->addConstraint(new Constraint\UniqueKey(
                'indexer_code',
                'FLYOK_INDEXER__INDEXER_CODE'
            ))
        ;

        $context->getDbHelper()->runCreateTable($indexerTbl);

    }
}
