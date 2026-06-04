<?php

/** @var \Flyokai\Application\Bootstrap\RootBootstrap $rootBootstrap */
/** @var \Flyokai\Application\Bootstrap\ModuleBootstrap $moduleBootstrap */

use function Amp\Injector\{arguments, definitions, names, object, singleton, value};
use function Amp\Injector\{injectableFactory, compositionFactory, compositionItem};
use Flyokai\User\User\UserRepository;
use Flyokai\User\Cluster\Repository\UserRepository as ClusterUserRepository;
use Flyokai\Application\Application\RepositoryContainer;
use Flyokai\User\Dto\User as UserDto;

$diConfig = $rootBootstrap->getDiConfig();

$service = $diConfig->getService(...);
$definition = $diConfig->getDefinition(...);

$diConfig
    ->addService(ClusterUserRepository::class, singleton(object(ClusterUserRepository::class)))
;

return [
    'aliases' => [
        UserRepository::class => ClusterUserRepository::class,
    ],

    'arguments' => [
        RepositoryContainer::class => [
            'repositories' => [
                UserDto::entityType() => $service(ClusterUserRepository::class),
            ]
        ]
    ],

    'definitions' => [
    ],

    'runtimeDefinitions' => [
    ]
];
