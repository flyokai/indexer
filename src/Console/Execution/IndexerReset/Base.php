<?php

namespace Flyokai\Indexer\Console\Execution\IndexerReset;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use Flyokai\Application\Console\Execution\SymfonyContext;
use Flyokai\Generic\Execution;
use Flyokai\Indexer\Console\InputDefinition\IndexerReset\BaseTuner as MyInputDefinition;
use Flyokai\Indexer\Indexer\IndexerRepository;
use Flyokai\Indexer\Indexer\IndexerRepositoryImpl;

/**
 * @implements Execution<SymfonyContext>
 */
class Base implements Execution
{
    /**
     * @param IndexerRepositoryImpl $repository
     */
    public function __construct(
        #[ServiceParameter] private IndexerRepository $repository,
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
    }

}
