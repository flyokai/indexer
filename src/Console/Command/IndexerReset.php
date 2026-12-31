<?php

namespace Flyokai\Indexer\Console\Command;

use Flyokai\Application\Console\AbstractCommand;
use Flyokai\DataMate\Helper\SelfFactory;

class IndexerReset extends AbstractCommand
{
    use SelfFactory;
    protected function configure()
    {
        $this->setName('indexer:reset');
        $this->setHelp(<<<'EOT'
Example: indexer:reset indexer_id
EOT
        );
        parent::configure();
    }
}
