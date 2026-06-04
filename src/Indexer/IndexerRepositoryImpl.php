<?php

namespace Flyokai\Indexer\Indexer;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use CuyZ\Valinor\MapperBuilder;
use Flyokai\ApplicationCore\Base\AbstractRepository;
use Flyokai\ApplicationCore\DB\InfraConnectionPool;
use Flyokai\DataMate\HasIdDto;
use Flyokai\Indexer\Dto\Indexer;
use Flyokai\Indexer\Dto\IndexerSolid;
use Flyokai\Indexer\Setup\TableName;

class IndexerRepositoryImpl extends AbstractRepository implements IndexerRepository
{
    public function __construct(
        #[ServiceParameter] InfraConnectionPool $connectionPool,
        MapperBuilder $mapperBuilder = new MapperBuilder
    ) {
        parent::__construct($connectionPool, $mapperBuilder);
    }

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
