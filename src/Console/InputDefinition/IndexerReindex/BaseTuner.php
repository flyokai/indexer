<?php

namespace Flyokai\Indexer\Console\InputDefinition\IndexerReindex;

use Flyokai\Generic\State;
use Flyokai\Generic\Tuner;
use Flyokai\SymfonyConsole\InputDefinition\DefinitionState;
use Flyokai\SymfonyConsole\InputDefinition\RequiredArgument;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputDefinition;

/**
 * @implements Tuner<InputDefinition>
 */
class BaseTuner implements Tuner
{
    public const INDEXER_ID ='indexer_id';

    /**
     * @param DefinitionState $state
     * @return DefinitionState
     */
    public function tune(State $state): State
    {
        $inputDefinition = $state->get();
        $inputDefinition->addArgument(new RequiredArgument(
            name: self::INDEXER_ID,
            mode: InputArgument::OPTIONAL|InputArgument::IS_ARRAY,
            description: 'Indexer ID',
            inputRequired: true,
        ));
        return $state;
    }
}
