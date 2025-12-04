<?php

namespace Flyokai\Indexer\Indexer;

use Flyokai\Indexer\IndexerStatus;

interface Indexer
{
    public function getId(): string;
    public function getStatus(): IndexerStatus;
    public function reindexAll(): void;
    public function reindexList(array $entityIds): void;
    public function invalidate(): void;
    public function getDependentEntityIds(string $indexerId, array $entityIds): array;
}
