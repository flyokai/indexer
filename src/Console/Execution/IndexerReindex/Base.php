<?php

namespace Flyokai\Indexer\Console\Execution\IndexerReindex;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use Flyokai\Application\Console\Execution\SymfonyContext;
use Flyokai\Generic\Execution;
use Flyokai\Indexer\Console\InputDefinition\IndexerReindex\BaseTuner as MyInputDefinition;
use Flyokai\Indexer\Indexer\IndexerFacade;
use Flyokai\Indexer\Indexer\IndexerFacadeImpl;
use Flyokai\Indexer\Indexer\IndexerRepository;
use Flyokai\Indexer\Indexer\IndexerRepositoryImpl;

/**
 * @implements Execution<SymfonyContext>
 */
class Base implements Execution
{
    /**
     * @param IndexerRepositoryImpl $repository
     * @param IndexerFacadeImpl $indexerFacade
     */
    public function __construct(
        #[ServiceParameter] private IndexerRepository $repository,
        #[ServiceParameter] private IndexerFacade $indexerFacade,
    )
    {
    }

    /**
     * @param SymfonyContext $context
     * @return void
     */
    public function execute(mixed $context): void
    {
        $this->_execute($context);
    }

    protected function _execute(SymfonyContext $context): void
    {
        $indexerId = $context->input->getArgument(MyInputDefinition::INDEXER_ID);
        if (empty($indexerId)) {
            $indexerId = null;
        }
        if (!empty($indexerId) && !is_array($indexerId)) {
            $indexerId = [$indexerId];
        }
        $this->indexerFacade->reindexAll($indexerId);
    }

}
