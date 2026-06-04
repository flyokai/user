<?php

namespace Flyokai\User\Bootstrap;

use Amp\Injector\Application as AmpApplication;
use Flyokai\Application\Bootstrap\Bootstrap as RootBootstrap;
use Flyokai\Application\Bootstrap\ModuleBootstrap;
use Flyokai\Application\Bootstrap\Type\Web as TypeWeb;

class WebBootstrap implements ModuleBootstrap, TypeWeb
{
    public function init(RootBootstrap $rootBootstrap): void
    {
        $rootBootstrap->addDiConfigFile(__DIR__.'/../config/diconfig_web.php', $this);
    }

    public function bootstrap(AmpApplication $application): void
    {
    }
}
