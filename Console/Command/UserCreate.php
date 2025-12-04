<?php

namespace Flyokai\User\Console\Command;

use Flyokai\Application\Console\AbstractCommand;
use Flyokai\DataMate\Helper\SelfFactory;

class UserCreate extends AbstractCommand
{
    use SelfFactory;
    protected function configure()
    {
        $this->setName('user:create');
        $this->setHelp(<<<'EOT'
Example: user:create --uname=test --email=test@example.com --role=support
EOT
        );
        parent::configure();
    }
}
