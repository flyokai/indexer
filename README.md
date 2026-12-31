# flyokai/indexer

> User docs → [`README.md`](README.md) · Agent quick-ref → [`CLAUDE.md`](CLAUDE.md) · Agent deep dive → [`AGENTS.md`](AGENTS.md)

> Search/indexing framework for Flyokai — pipeline-based reindexing, atomic table swap, and a registry for module-defined indexers.

Indexer modules implement the `Indexer` interface and register themselves via DI composition. The framework provides batch sources, atomic table swap, and the operational commands.

## Features

- `Indexer` interface and `IndexerFacade` orchestrator
- `IndexerStatus` enum — Working, Valid, Invalid, Suspended
- `Pipeline\FullSource` — async batched iteration over an entire table
- `Pipeline\SourceFromIds` — single-batch iteration for a known set of IDs
- `TableSwitcherTrait` — atomic CREATE/RENAME/DROP table swap
- Console commands: `indexer:reindex`, `indexer:reset`
- `flyok_indexer` table for status persistence

## Installation

```bash
composer require flyokai/indexer
```

## Quick start

### Implementing an indexer

```php
use Flyokai\Indexer\Indexer;
use Flyokai\Indexer\IndexerStatus;

final class ProductSearchIndexer implements Indexer
{
    public function getId(): string         { return 'catalog_product_search'; }
    public function getStatus(): IndexerStatus { /* … */ }

    public function reindexAll(): void
    {
        // use Pipeline\FullSource + a Processor pipeline
    }

    public function reindexList(array $entityIds): void
    {
        // use Pipeline\SourceFromIds for the targeted IDs
    }

    public function invalidate(): void { /* … */ }

    public function getDependentEntityIds(): array { return []; }
}
```

Register the implementation into the DI composition `indexerFacade:items` (one composition entry per indexer).

### Triggering reindex

```bash
bin/flyok-console indexer:reindex catalog_product_search
bin/flyok-console indexer:reindex            # all indexers
bin/flyok-console indexer:reset              # reset status
```

## Atomic table swap

```php
use Flyokai\Indexer\TableSwitcherTrait;

final class MyIndexer implements Indexer
{
    use TableSwitcherTrait;

    public function reindexAll(): void
    {
        $this->switchTable($adapter, 'flyok_search_product', function (string $tempTable) use ($adapter) {
            // populate $tempTable with fresh data
        });
        // Steps:
        // 1. CREATE TABLE temp LIKE original
        // 2. populate temp
        // 3. RENAME original → backup, temp → original
        // 4. DROP backup
    }
}
```

The temp table name uses an 8-byte hex suffix to avoid collisions.

## Pipeline integration

`Pipeline\FullSource` wraps `TableRangeConditionGenerator` (from [`laminas-db-bulk-update`](https://github.com/flyokai/laminas-db-bulk-update)) and exposes batches as a `DataSource`:

```php
use Flyokai\Indexer\Pipeline\FullSource;

$source = new FullSource(
    rangeGenerator: $factory->createForTable('catalog_product', 'entity_id'),
    batchSize: 1000,
);

$pipeline = new ProcessorComposition([
    new LoadProcessor(),
    new TransformProcessor(),
    new SaveProcessor(),
]);

$pipeline->setSource($source);
$pipeline->run();
```

`Pipeline\SourceFromIds` is the equivalent for a known list of IDs (single batch with an `IN` condition).

## Database schema

`flyok_indexer`:

| Column | Type | Notes |
|--------|------|-------|
| `indexer_id` | INT | PK, AI |
| `indexer_code` | VARCHAR | UNIQUE |
| `status` | VARCHAR | enum |
| `updated` | TIMESTAMP |  |

## DI configuration

- `IndexerFacadeImpl` is a singleton built from a `CompositionOrdered` of indexer implementations.
- Other modules register concrete indexers into the composition via `compositionItem(...)`.

## Gotchas

- **Indexers come from other modules.** This package provides the framework; concrete indexers live in business modules.
- **Async queue population** — `FullSource` uses `EventLoop::queue()` for concurrent iteration.
- **Random temp-table suffix** — 8 bytes hex; collision risk is negligible but not zero.
- **`getDependentEntityIds()` is unimplemented in the base.** TODO in framework code.
- **Bootstrap types: base, cli, setup.** No web/worker bootstraps — indexer logic runs on CLI and during setup.

## See also

- [`flyokai/amp-data-pipeline`](https://github.com/flyokai/amp-data-pipeline) — the pipeline primitives
- [`flyokai/laminas-db-bulk-update`](https://github.com/flyokai/laminas-db-bulk-update) — range chunking
- [`flyokai/application`](https://github.com/flyokai/application) — DI / CLI / DB infrastructure

## License

MIT
