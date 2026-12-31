<?php

namespace Flyokai\Indexer\Console\Command;

use Flyokai\Application\Console\AbstractCommand;
use Flyokai\DataMate\Helper\SelfFactory;

class IndexerReindex extends AbstractCommand
{
    use SelfFactory;
    protected function configure()
    {
        $this->setName('indexer:reindex');
        $this->setHelp(<<<'EOT'
Example: indexer:reindex indexer_id
EOT
        );
        parent::configure();
    }
}
