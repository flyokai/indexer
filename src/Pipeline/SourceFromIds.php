<?php

namespace Flyokai\Indexer\Pipeline;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use Amp\Pipeline\ConcurrentIterator;
use Amp\Pipeline\Internal\ConcurrentArrayIterator;
use Amp\Pipeline\Pipeline;
use Wtsergo\AmpDataPipeline\DataItem\DataItem;
use Wtsergo\AmpDataPipeline\DataSource;
use Wtsergo\LaminasDbBulkUpdate\SelectConditionFactory;

class SourceFromIds implements DataSource
{
    /**
     * @var ConcurrentArrayIterator<DataItem>
     */
    private ConcurrentArrayIterator $iterator;

    public function __construct(
        #[ServiceParameter] protected SelectConditionFactory $selectConditionFactory,
        protected array $entityIds
    )
    {
    }

    public function getIterator(): ConcurrentIterator
    {
        return $this->iterator ??= new ConcurrentArrayIterator([$this->getDataItem()]);
    }

    protected DataItem $dataItem;
    protected function getDataItem(): DataItem
    {
        return $this->dataItem ??= (new BatchItem)
            ->withBatchInfo(BatchInfo::selfCreate(
                id: 0,
                entityIds: $this->entityIds,
                entityIdsCondition: $this->selectConditionFactory->in($this->entityIds)
            ))
            ;
    }
}
