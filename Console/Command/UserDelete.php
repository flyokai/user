<?php

namespace Flyokai\User\Console\Command;

use Flyokai\Application\Console\AbstractCommand;
use Flyokai\DataMate\Helper\SelfFactory;

class UserDelete extends AbstractCommand
{
    use SelfFactory;
    protected function configure()
    {
        $this->setName('user:delete');
        $this->setHelp(<<<'EOT'
Example: user:delete
EOT
        );
        parent::configure();
    }
}
