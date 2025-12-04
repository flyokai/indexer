<?php

namespace Flyokai\Indexer\Bootstrap;

use Amp\Injector\Application as AmpApplication;
use Flyokai\Application\Bootstrap\Bootstrap as RootBootstrap;
use Flyokai\Application\Bootstrap\ModuleBootstrap;
use Flyokai\Application\Bootstrap\Type\Base as TypeBase;

class BaseBootstrap implements ModuleBootstrap, TypeBase
{
    public function init(RootBootstrap $rootBootstrap): void
    {
        $rootBootstrap->addDiConfigFile(__DIR__.'/../config/diconfig.php', $this);
    }

    public function bootstrap(AmpApplication $application): void
    {
    }
}
