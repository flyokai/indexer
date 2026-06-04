# flyokai/indexer

> User docs → [`README.md`](README.md) · Agent quick-ref → [`CLAUDE.md`](CLAUDE.md) · Agent deep dive → [`AGENTS.md`](AGENTS.md)

Search/indexing framework with pipeline processing and atomic table swap.

See [AGENTS.md](AGENTS.md) for detailed module knowledge.

## Quick Reference

- **Core**: `Indexer` interface, `IndexerFacade` orchestrator
- **Status**: Working, Valid, Invalid, Suspended
- **Pipeline**: `FullSource` (all entities, batched), `SourceFromIds` (specific IDs)
- **Table swap**: CREATE temp → RENAME original→backup, temp→original → DROP backup
- **Table**: flyok_indexer (indexer_id, indexer_code, status)
- **Commands**: `indexer:reindex`, `indexer:reset`
