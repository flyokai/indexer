<?php

namespace Flyokai\Indexer\Dto;

use Flyokai\DataMate\HasAltId;
use Flyokai\DataMate\HasIdDto;
use Flyokai\DataMate\Solid;
use Flyokai\Indexer\IndexerStatus;

class IndexerSolid implements HasIdDto, HasAltId, Solid
{
    use IndexerTrait;
    use \Flyokai\DataMate\Helper\Solid;
    private string $fragileClassName = Indexer::class;
    public function __construct(
        public readonly IndexerStatus $status,
        public readonly string        $indexer_code,
        public readonly int           $indexer_id,
        public readonly string        $updated,
    )
    {
    }
}
