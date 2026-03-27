<?php

namespace Flyokai\Indexer\Dto;

use Flyokai\DataMate\Draft;
use Flyokai\DataMate\HasAltId;
use Flyokai\DataMate\HasIdDto;
use Flyokai\Indexer\IndexerStatus;

class Indexer implements HasIdDto, HasAltId, Draft
{
    use IndexerTrait;
    use \Flyokai\DataMate\Helper\Draft;
    private string $solidClassName = IndexerSolid::class;
    public function __construct(
        public readonly IndexerStatus $status,
        public readonly string        $indexer_code,
        public readonly ?int          $indexer_id = null,
        public readonly ?string       $updated = null,
    )
    {
    }
}
