<?php

/** @var \Flyokai\Application\Bootstrap\RootBootstrap $rootBootstrap */
/** @var \Flyokai\Application\Bootstrap\ModuleBootstrap $moduleBootstrap */

use Amp\Injector\Composition\CompositionOrdered;
use Amp\Injector\Definitions;
use Amp\Injector\Weaver\RuntimeTypeWeaver;
use Flyokai\Indexer\Indexer\IndexerFacade;
use Flyokai\Indexer\Indexer\IndexerFacadeImpl;
use Flyokai\Indexer\Indexer\IndexerRepository;
use Flyokai\Indexer\Indexer\IndexerRepositoryImpl;
use function Amp\Injector\{arguments, compositionFactory, names, object, singleton};

$diConfig = $rootBootstrap->getDiConfig();

$diConfig
    ->addService(IndexerRepositoryImpl::class, singleton(object(IndexerRepositoryImpl::class)))
    ->addService(IndexerFacadeImpl::class, singleton(object(
        IndexerFacadeImpl::class,
        arguments(names()
            ->with('indexers', compositionFactory(CompositionOrdered::selfFactory(
                flags: CompositionOrdered::FLAG_KEEP_KEYS
            )))
        )
    )))
;

return [
    'aliases' => [
        IndexerRepository::class => IndexerRepositoryImpl::class,
        IndexerFacade::class => IndexerFacadeImpl::class,
    ],

    'arguments' => [
    ],

    'definitions' => [
    ],

    'runtimeDefinitions' => [
    ]
];
