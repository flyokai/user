<?php

namespace Flyokai\User\Bootstrap;

use Amp\Injector\Application as AmpApplication;
use Flyokai\Application\Bootstrap\Bootstrap as RootBootstrap;
use Flyokai\Application\Bootstrap\ModuleBootstrap;
use Flyokai\Application\Bootstrap\Type\Web as TypeWeb;
use Flyokai\Application\Http\RouterBuilder;

class WebBootstrap implements ModuleBootstrap, TypeWeb
{
    public function init(RootBootstrap $rootBootstrap): void
    {
        $rootBootstrap->addDiConfigFile(__DIR__.'/../config/diconfig_web.php', $this);
    }

    public function bootstrap(AmpApplication $application): void
    {
        $container = $application->getContainer();
        $routes = [
        ];

        /** @var RouterBuilder $routerBuilder */
        $routerBuilder = $container->get('httpRouterBuilder:default');

        foreach ($routes as $route) {
            $routerBuilder->addRoute(...$route);
        }
    }
}
