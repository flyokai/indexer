<?php

namespace Flyokai\Indexer\Pipeline;

use Wtsergo\AmpDataPipeline\DataItem\DataItemImpl;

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
