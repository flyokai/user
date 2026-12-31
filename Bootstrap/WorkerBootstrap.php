<?php

namespace Flyokai\User\Bootstrap;

use Amp\Injector\Application as AmpApplication;
use Flyokai\Application\Bootstrap\Bootstrap as RootBootstrap;
use Flyokai\Application\Bootstrap\ModuleBootstrap;
use Flyokai\Application\Bootstrap\Type\Web as TypeWeb;
use Flyokai\Application\Bootstrap\Type\Worker as TypeWorker;

class WorkerBootstrap implements ModuleBootstrap, TypeWorker
{
    public function __construct(
        protected ModuleBootstrap&TypeWeb $webBootstrap = new WebBootstrap
    )
    {
    }

    public function init(RootBootstrap $rootBootstrap): void
    {
        $this->webBootstrap->init($rootBootstrap);
        $rootBootstrap->addDiConfigFile(__DIR__ . '/../config/diconfig_worker.php', $this);
    }

    public function bootstrap(AmpApplication $application): void
    {
        $this->webBootstrap->bootstrap($application);
    }

}
