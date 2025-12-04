<?php

namespace Flyokai\Indexer\Indexer;

use Flyokai\Application\Base\AbstractRepository;
use Flyokai\DataMate\HasIdDto;
use Flyokai\Indexer\Dto\Indexer;
use Flyokai\Indexer\Dto\IndexerSolid;
use Flyokai\Indexer\Setup\TableName;

class IndexerRepositoryImpl extends AbstractRepository implements IndexerRepository
{
    public function tableName(): string
    {
        return TableName::INDEXER->value;
    }

    public function entityType(): string
    {
        return Indexer::entityType();
    }

    public function dtoClassName(bool $solid=false): string
    {
        return $solid ? IndexerSolid::class : Indexer::class;
    }

    public function get(HasIdDto|int|string|array $entityId, mixed ...$tweaks): IndexerSolid
    {
        return parent::get($entityId);
    }
}
