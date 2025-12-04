<?php

namespace Flyokai\User\Bootstrap;

use Amp\Injector\Application as AmpApplication;
use Flyokai\Application\Bootstrap\Bootstrap as RootBootstrap;
use Flyokai\Application\Bootstrap\CompositionBootstrap;
use Flyokai\Application\Bootstrap\ModuleBootstrap;
use Flyokai\User\Bootstrap\BaseBootstrap;
use Flyokai\User\Bootstrap\WebBootstrap;

class Bootstrap implements ModuleBootstrap
{
    use CompositionBootstrap;
    public function __construct(
        /** @var array<string, ModuleBootstrap> **/
        private array $composition = [
            'base' => new BaseBootstrap,
            'cluster' => new ClusterBootstrap,
            'worker' => new WorkerBootstrap,
            'web' => new WebBootstrap,
            'cli' => new CliBootstrap,
            'setup' => new SetupBootstrap,
        ]
    ) {
    }

    /**
     * @return ModuleBootstrap[]
     */
    protected function modules(): array
    {
        return $this->composition;
    }

}
