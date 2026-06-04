<?php

namespace Flyokai\User\Bootstrap;

use Amp\Injector\Application as AmpApplication;
use Flyokai\Application\Bootstrap\Bootstrap as RootBootstrap;
use Flyokai\Application\Bootstrap\ModuleBootstrap;
use Flyokai\Application\Bootstrap\Type\Cluster as TypeCluster;

class ClusterBootstrap implements ModuleBootstrap, TypeCluster
{
    public function init(RootBootstrap $rootBootstrap): void
    {
        $rootBootstrap->addDiConfigFile(__DIR__ . '/../config/diconfig_cluster.php', $this);
    }

    public function bootstrap(AmpApplication $application): void
    {
    }

}
