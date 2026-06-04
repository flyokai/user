<?php

namespace Flyokai\User\Bootstrap;

use Amp\Injector\Application as AmpApplication;
use Flyokai\Application\Bootstrap\Bootstrap as RootBootstrap;
use Flyokai\Application\Bootstrap\ModuleBootstrap;
use Flyokai\Application\Bootstrap\Type\Setup as TypeSetup;

class SetupBootstrap implements ModuleBootstrap, TypeSetup
{
    public function init(RootBootstrap $rootBootstrap): void
    {
        $rootBootstrap->addDiConfigFile(__DIR__ . '/../config/diconfig_setup.php', $this);
    }

    public function bootstrap(AmpApplication $application): void
    {

    }
}
