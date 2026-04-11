<?php

namespace Flyokai\Indexer\Dto;

use Flyokai\DataMate\HasAltId;
use Flyokai\DataMate\HasIdDto;
use Flyokai\DataMate\Solid;
use Flyokai\DbSchema\Attribute\Column;
use Flyokai\DbSchema\Attribute\PrimaryKey;
use Flyokai\DbSchema\Attribute\Table;
use Flyokai\DbSchema\Attribute\UniqueKey;
use Flyokai\Indexer\IndexerStatus;

#[Table(name: 'flyok_indexer')]
#[UniqueKey(name: 'FLYOK_INDEXER__INDEXER_CODE', columns: ['indexer_code'])]
class IndexerSolid implements HasIdDto, HasAltId, Solid
{
    use IndexerTrait;
    use \Flyokai\DataMate\Helper\Solid;
    private string $draftClassName = Indexer::class;
    public function __construct(
        #[Column(length: 32)]
        public readonly IndexerStatus $status,
        #[Column(length: 32)]
        public readonly string        $indexer_code,
        #[PrimaryKey(autoIncrement: true)]
        public readonly int           $indexer_id,
        #[Column(type: 'timestamp', defaultExpression: 'CURRENT_TIMESTAMP', onUpdateExpression: 'CURRENT_TIMESTAMP')]
        public readonly string        $updated,
    )
    {
    }
}
