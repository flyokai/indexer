<?php

namespace Flyokai\Indexer\Pipeline;

use Flyokai\AmpDataPipeline\DataItem\DataItemImpl;

class BatchItem extends DataItemImpl
{
    protected BatchInfo $batchInfo;
    public function batchInfo(): BatchInfo
    {
        return $this->batchInfo;
    }
    public function withBatchInfo(BatchInfo $batchInfo): self
    {
        $clone = clone $this;
        $clone->batchInfo = $batchInfo;
        return $clone;
    }
}
