<?php

namespace Flyokai\Indexer\Pipeline;

use Flyokai\LaminasDbBulkUpdate\SelectCondition;

class BatchInfo
{
    public function __construct(
        public readonly int             $id,
        public readonly array           $entityIds,
        public readonly SelectCondition $entityIdsCondition,
    )
    {
    }

    public static function selfCreate(int $id, array $entityIds, SelectCondition $entityIdsCondition): self
    {
        return new BatchInfo(
            id: $id,
            entityIds: $entityIds,
            entityIdsCondition: $entityIdsCondition
        );
    }
}
