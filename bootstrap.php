<?php

use Flyokai\Indexer\Bootstrap\Bootstrap;
use Flyokai\Application\Bootstrap\Registry;

Registry::addModule(
    'flyokai/indexer',
    Bootstrap::class,
    ['flyokai/application']
);
