<?php
/**
 * indexer example — a minimal Indexer implementation.
 *
 * Real indexers are wired into the framework via DI composition (`indexerFacade:items`)
 * and triggered by `bin/flyok-console indexer:reindex`. This example is standalone — it
 * shows the interface contract and the atomic table-swap pattern.
 *
 * Run from project root (inspection only — no DB writes):
 *   php vendor/flyokai/indexer/examples/dummy_indexer.php
 */

require __DIR__ . '/../../../../vendor/autoload.php';

use Flyokai\Indexer\Indexer;
use Flyokai\Indexer\IndexerStatus;

final class DummyIndexer implements Indexer
{
    private IndexerStatus $status = IndexerStatus::Valid;

    public function __construct(private readonly string $code = 'dummy_widget') {}

    public function getId(): string { return $this->code; }
    public function getStatus(): IndexerStatus { return $this->status; }

    public function reindexAll(): void
    {
        $this->status = IndexerStatus::Working;

        // Real indexers do this against a Laminas\Db\Adapter\Adapter:
        //
        //   $temp = $this->code . '_tmp_' . bin2hex(random_bytes(4));
        //   $adapter->query("CREATE TABLE {$temp} LIKE flyok_search_widget", []);
        //   // … populate $temp …
        //   $adapter->query("RENAME TABLE flyok_search_widget TO {$temp}_bak, {$temp} TO flyok_search_widget", []);
        //   $adapter->query("DROP TABLE {$temp}_bak", []);

        // For this example, we just simulate the pipeline:
        $this->simulatePipelineRun(entitiesEstimated: 1234);

        $this->status = IndexerStatus::Valid;
    }

    public function reindexList(array $entityIds): void
    {
        $this->status = IndexerStatus::Working;
        echo "Re-indexing " . count($entityIds) . " specific entities\n";
        $this->status = IndexerStatus::Valid;
    }

    public function invalidate(): void
    {
        $this->status = IndexerStatus::Invalid;
    }

    public function getDependentEntityIds(): array
    {
        return [];   // not implemented in the framework yet
    }

    private function simulatePipelineRun(int $entitiesEstimated): void
    {
        echo "[{$this->code}] full reindex started ({$entitiesEstimated} entities expected)\n";
        // In a real indexer:
        //   $source   = new FullSource(rangeGenerator: …, batchSize: 1000);
        //   $pipeline = new ProcessorComposition([new LoadProcessor(), new TransformProcessor(), new SaveProcessor()]);
        //   $pipeline->setSource($source);
        //   $pipeline->run();
        echo "[{$this->code}] full reindex complete\n";
    }
}

$indexer = new DummyIndexer();
echo "Initial status: {$indexer->getStatus()->value}\n";

$indexer->reindexAll();
echo "After reindexAll(): {$indexer->getStatus()->value}\n";

$indexer->invalidate();
echo "After invalidate(): {$indexer->getStatus()->value}\n";

$indexer->reindexList([1, 2, 3, 7]);
echo "After reindexList(): {$indexer->getStatus()->value}\n";
