<?php

namespace Flyokai\User\Bootstrap;

use Amp\Injector\Application as AmpApplication;
use Flyokai\Application\Bootstrap\Bootstrap as RootBootstrap;
use Flyokai\Application\Bootstrap\ModuleBootstrap;
use Flyokai\Application\Bootstrap\Type\Cli as TypeCli;

class CliBootstrap implements ModuleBootstrap, TypeCli
{
    public function init(RootBootstrap $rootBootstrap): void
    {
        $rootBootstrap->addDiConfigFile(__DIR__ . '/../config/diconfig_cli.php', $this);
    }

    public function bootstrap(AmpApplication $application): void
    {

    }
}
