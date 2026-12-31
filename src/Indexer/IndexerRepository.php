<?php

namespace Flyokai\Indexer\Indexer;

use Flyokai\ApplicationCore\Exception\EntityNotFoundException;
use Flyokai\DataMate\HasIdDto;
use Flyokai\Indexer\Dto\Indexer;
use Flyokai\Indexer\Dto\IndexerSolid;

interface IndexerRepository
{
    /**
     * @param Indexer|IndexerSolid|positive-int|non-empty-string|non-empty-string[] $entityId
     * @param mixed ...$tweaks
     * @return IndexerSolid
     *
     * @throws EntityNotFoundException
     */
    public function get(HasIdDto|int|string|array $entityId, mixed ...$tweaks): IndexerSolid;

    /**
     * @param Indexer|IndexerSolid $indexer
     * @param mixed ...$tweaks
     * @return static
     */
    public function save(HasIdDto $indexer, mixed ...$tweaks): static;

    /**
     * @param Indexer|IndexerSolid|positive-int|non-empty-string $indexer
     * @param mixed ...$tweaks
     * @return static
     *
     * @throws EntityNotFoundException
     */
    public function delete(HasIdDto|int|string $indexer, mixed ...$tweaks): static;
}
