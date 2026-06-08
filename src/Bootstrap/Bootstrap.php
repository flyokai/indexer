<?php

namespace Flyokai\Indexer\Bootstrap;

use Flyokai\Application\Bootstrap\CompositionBootstrap;
use Flyokai\Application\Bootstrap\ModuleBootstrap;

class Bootstrap implements ModuleBootstrap
{
    use CompositionBootstrap;
    public function __construct(
        /** @var array<string, ModuleBootstrap> **/
        private array $composition = [
            'base' => new BaseBootstrap,
            'cli' => new CliBootstrap,
            'setup' => new SetupBootstrap,
        ]
    ) {
    }

    /**
     * @return ModuleBootstrap[]
     */
    protected function modules(): array
    {
        return $this->composition;
    }

}
