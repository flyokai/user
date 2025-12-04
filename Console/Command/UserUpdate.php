<?php

namespace Flyokai\User\Console\Command;

use Flyokai\Application\Console\AbstractCommand;
use Flyokai\DataMate\Helper\SelfFactory;

class UserUpdate extends AbstractCommand
{
    use SelfFactory;
    protected function configure()
    {
        $this->setName('user:update');
        $this->setHelp(<<<'EOT'
Example: user:update --role=support --password test
EOT
        );
        parent::configure();
    }
}
