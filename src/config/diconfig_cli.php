<?php

/** @var \Flyokai\Application\Bootstrap\RootBootstrap $rootBootstrap */
/** @var \Flyokai\Application\Bootstrap\ModuleBootstrap $moduleBootstrap */

use function Amp\Injector\{arguments, definitions, names, object, singleton, value};
use function Amp\Injector\{injectableFactory, compositionFactory, compositionItem};
use Flyokai\Indexer\Console\Command\IndexerReset as IndexerResetCommand;
use Flyokai\Indexer\Console\Command\IndexerReindex as IndexerReindexCommand;
use Flyokai\Indexer\Console\InputDefinition\IndexerReset\BaseTuner as IndexerResetDefinitionBaseTuner;
use Flyokai\Indexer\Console\Execution\IndexerReset\Base as IndexerResetExecutionBase;
use Flyokai\Indexer\Console\InputDefinition\IndexerReindex\BaseTuner as IndexerReindexDefinitionBaseTuner;
use Flyokai\Indexer\Console\Execution\IndexerReindex\Base as IndexerReindexExecutionBase;

$diConfig = $rootBootstrap->getDiConfig();

$service = $diConfig->getService(...);
$definition = $diConfig->getDefinition(...);

$diConfig
    ->addCommandDefinitions('command:indexer-reset', IndexerResetCommand::class)
    ->addCommandDefinitions('command:indexer-reindex', IndexerReindexCommand::class)
;

return [
    'aliases' => [
    ],

    'arguments' => [
        'cli:command:loader' => [
            'commands' => [
                'indexer:reset' => $definition('command:indexer-reset'),
                'indexer:reindex' => $definition('command:indexer-reindex'),
            ]
        ],
        'command:indexer-reset:definition:tuner' => [
            'items' => [
                'base' => compositionItem(object(IndexerResetDefinitionBaseTuner::class)),
            ]
        ],
        'command:indexer-reset:execution' => [
            'items' => [
                'base' => compositionItem(object(IndexerResetExecutionBase::class)),
            ]
        ],
        'command:indexer-reindex:definition:tuner' => [
            'items' => [
                'base' => compositionItem(object(IndexerReindexDefinitionBaseTuner::class)),
            ]
        ],
        'command:indexer-reindex:execution' => [
            'items' => [
                'base' => compositionItem(object(IndexerReindexExecutionBase::class)),
            ]
        ],
    ],

    'definitions' => [
    ],

    'runtimeDefinitions' => [
    ]
];
