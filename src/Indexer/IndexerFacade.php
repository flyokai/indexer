<?php

namespace Flyokai\Indexer\Indexer;

interface IndexerFacade
{
    public function getIndexer(string $id): Indexer;
    public function reindexAll(?array $indexerIds=null): void;
    public function reindexList(string $indexerId, array $entityIds): void;
}
