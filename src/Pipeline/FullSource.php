<?php

namespace Flyokai\Indexer\Pipeline;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use Amp\Pipeline\ConcurrentIterator;
use Amp\Pipeline\Internal\ConcurrentQueueIterator;
use Amp\Pipeline\Queue;
use Laminas\Db\Sql\Sql;
use Laminas\Db\Sql\Where;
use Revolt\EventLoop;
use Flyokai\ApplicationCore\DB\ConnectionPool;
use Flyokai\AmpDataPipeline\DataItem\DataItem;
use Flyokai\AmpDataPipeline\DataSource;
use Flyokai\LaminasDbBulkUpdate\SelectConditionFactory;
use Flyokai\LaminasDbBulkUpdate\SelectRangeCondition;
use Flyokai\LaminasDbBulkUpdate\TableRangeConditionGenerator;
use Flyokai\LaminasDbBulkUpdate\TableRangeConditionGeneratorFactory;

class FullSource implements DataSource
{
    /**
     * @var Queue<DataItem>|null
     */
    protected ?Queue $queue = null;

    /**
     * @var ConcurrentQueueIterator<DataItem>|null
     */
    private ?ConcurrentQueueIterator $iterator;
    public function __construct(
        #[ServiceParameter] protected ConnectionPool         $connectionPool,
        #[ServiceParameter] protected SelectConditionFactory $selectConditionFactory,
        protected string                                     $tableName,
        protected string                                     $idColumnName,
        protected ?int                                       $batchSize = null,
        protected ?int                                       $bufferSize = null,
    )
    {
        $this->batchSize ??= TableRangeConditionGeneratorFactory::DEFAULT_RANGE_SIZE;
        $this->bufferSize ??= 0;
    }

    public function getIterator(): ConcurrentIterator
    {
        if (!isset($this->queue)) {
            $this->queue = new Queue($this->bufferSize);
            $this->iterator = $this->queue->iterate();
            EventLoop::queue($this->populateQueue(...));
        }
        return $this->iterator;
    }

    protected function populateQueue(): void
    {
        $tableName = $this->tableName;
        $idColumnName = $this->idColumnName;
        $conditionGenerator = $this->createTableRangeConditionGenerator(
            $tableName, $idColumnName
        );
        $sql = $this->createSql();
        $batchId = 0;
        $columns = [$idColumnName];
        foreach ($conditionGenerator->conditions() as $condition) {
            $select = $sql->select()
                ->from(['main' => $this->tableName])
                ->columns($columns)
                ->where(static function (Where $where) use ($condition, $idColumnName) {
                    $condition->apply('main.'.$idColumnName, $where);
                })
            ;
            $entityIds = [];
            $__stmt = $sql->prepareStatementForSqlObject($select);
            foreach ($__stmt->execute() as $row) {
                $entityIds[] = $row[$idColumnName];
            }
            if (empty($entityIds)) continue;
            $this->queue->push((new BatchItem)
                ->withBatchInfo(BatchInfo::selfCreate(
                    id: $batchId++,
                    entityIds: $entityIds,
                    entityIdsCondition: $condition,
                ))
            );
        }
        $this->queue->complete();
    }

    protected function createRangeFromIds(array $ids): SelectRangeCondition
    {
        return $this->selectConditionFactory->range(
            array_reduce(
                $ids,
                fn (int $carry, int $value) => (int)min($carry, $value),
                PHP_INT_MAX
            ),
            array_reduce(
                $ids,
                fn (int $carry, int $value) => (int)max($carry, $value),
                0
            ),
        );
    }

    protected function createTableRangeConditionGenerator(
        string $tableName, string $fieldName
    ): TableRangeConditionGenerator
    {
        return TableRangeConditionGeneratorFactory::createFromAdapter($this->createSql()->getAdapter(), $this->batchSize)
            ->createForTable($tableName, $fieldName);
    }

    protected function createSql(): Sql
    {
        return new Sql($this->connectionPool->createConnection());
    }
}
