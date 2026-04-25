# flyokai/indexer

> User docs → [`README.md`](README.md) · Agent quick-ref → [`CLAUDE.md`](CLAUDE.md) · Agent deep dive → [`AGENTS.md`](AGENTS.md)

Search and indexing operations framework with pipeline-based data processing.

## Key Abstractions

### Core Interfaces
- `Indexer` — contract: `getId()`, `getStatus()`, `reindexAll()`, `reindexList(entityIds)`, `invalidate()`, `getDependentEntityIds()`
- `IndexerFacade` / `IndexerFacadeImpl` — orchestrates indexers from DI Composition, filters by ID
- `IndexerRepository` / `IndexerRepositoryImpl` — persists indexer metadata in `flyok_indexer` table

### IndexerStatus Enum
Working, Valid, Invalid, Suspended

### DTOs
- `Indexer` (mutable), `IndexerSolid` (immutable)
- `IndexerTrait`: type='indexer', idKey='indexer_id', altIdKey=['indexer_code']

### Pipeline (Data Processing)
- `Pipeline\FullSource` — DataSource iterating ALL entities by range using `TableRangeConditionGenerator`. Default batch: 1000, uses `Amp\Pipeline\Queue` for async
- `Pipeline\SourceFromIds` — DataSource for specific ID list, creates single batch with IN condition
- `Pipeline\BatchInfo` — batch metadata (id, entityIds, SelectCondition)
- `Pipeline\BatchItem` — data pipeline item wrapper

### TableSwitcherTrait
Atomic table swap for full reindex:
1. CREATE TABLE temp LIKE original
2. RENAME original → backup, temp → original
3. DROP backup

### Database Schema (flyok_indexer)
- indexer_id (PK), indexer_code (UNIQUE), status (VARCHAR), updated (TIMESTAMP)

### Console Commands
- `indexer:reindex`, `indexer:reset`

## DI Configuration
- IndexerFacadeImpl with `CompositionOrdered` of indexer implementations
- Other modules register concrete indexers into the composition

## Gotchas

- **Indexers registered externally**: this module provides framework only; concrete indexers come from other modules
- **Async queue population**: FullSource uses EventLoop::queue() for concurrent iteration
- **Table swap uses random suffix**: 8 bytes hex on temp tables to avoid collisions
- **Dependency resolution not yet implemented**: TODO in code for getDependentEntityIds
- **Bootstrap types**: base, cli, setup only (no web/worker)
