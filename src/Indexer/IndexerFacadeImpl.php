<?php

namespace Flyokai\Indexer\Indexer;

use Amp\Injector\Composition\Composition;
use Amp\Injector\Composition\CompositionOrdered;

class IndexerFacadeImpl implements IndexerFacade
{
    /**
     * @param CompositionOrdered $indexers
     */
    public function __construct(
        protected Composition $indexers
    )
    {
    }

    public function getIndexer(string $id): Indexer
    {
        $filter = new \CallbackFilterIterator(
            $this->indexers->getIterator(),
            fn (Indexer $indexer) => $indexer->getId() === $id
        );
        foreach ($filter as $indexer) break;
        if (!$indexer) {
            throw new \UnexpectedValueException("Indexer not found: $id");
        }
        return $indexer;
    }

    public function reindexAll(?array $indexerIds = null): void
    {
        // TODO: Add expand dependencies
        $filter = new \CallbackFilterIterator(
            $this->indexers->getIterator(),
            fn (Indexer $indexer) => null === $indexerIds || in_array($indexer->getId(), $indexerIds)
        );
        foreach ($filter as $indexer) {
            $indexer->reindexAll();
        }
    }

    public function reindexList(string $indexerId, array $entityIds): void
    {
        // TODO: Add expand dependencies
        $this->getIndexer($indexerId)->reindexList($entityIds);
    }

}
