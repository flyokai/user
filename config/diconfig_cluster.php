<?php

/** @var \Flyokai\Application\Bootstrap\RootBootstrap $rootBootstrap */
/** @var \Flyokai\Application\Bootstrap\ModuleBootstrap $moduleBootstrap */

use function Amp\Injector\{arguments, definitions, names, object, singleton, value};
use function Amp\Injector\{injectableFactory, compositionFactory, compositionItem};
use Flyokai\User\User\UserRepository;
use Flyokai\User\User\UserRepositoryImpl;
use Flyokai\User\User\UserRepositoryCached;
use Flyokai\Application\Application\RepositoryCache;
use Flyokai\Application\Application\RepositoryContainer;
use Flyokai\User\Dto\User as UserDto;

$diConfig = $rootBootstrap->getDiConfig();

$service = $diConfig->getService(...);
$definition = $diConfig->getDefinition(...);

$diConfig
    ->addService(
        UserRepositoryCached::class,
        singleton(object(
            UserRepositoryCached::class,
            arguments(names()
                ->with('repository', $service(UserRepositoryImpl::class))
                ->with('cache', object(RepositoryCache::class,
                    arguments(names()
                        ->with('entityType', value(UserDto::entityType()))
                    )
                ))
            )
        ))
    )
;

return [
    'aliases' => [
        UserRepository::class => UserRepositoryCached::class,
    ],

    'arguments' => [
        RepositoryContainer::class => [
            'repositories' => [
                UserDto::entityType() => $service(UserRepositoryCached::class),
            ]
        ]
    ],

    'definitions' => [
    ],

    'runtimeDefinitions' => [
    ]
];
