<?php

/** @var \Flyokai\Application\Bootstrap\RootBootstrap $rootBootstrap */
/** @var \Flyokai\Application\Bootstrap\ModuleBootstrap $moduleBootstrap */

use Amp\Injector\Definitions;
use Amp\Injector\Weaver\RuntimeTypeWeaver;
use function Amp\Injector\{arguments, compositionFactory, names, object, singleton};
use Flyokai\User\User\UserRepository;
use Flyokai\User\User\UserRepositoryImpl;
use Flyokai\User\User\UserManagement;
use Flyokai\User\User\UserManagementImpl;
use Flyokai\Application\Application\RepositoryContainer;
use Flyokai\User\Dto\User as UserDto;

$diConfig = $rootBootstrap->getDiConfig();

$service = $diConfig->getService(...);
$definition = $diConfig->getDefinition(...);

$diConfig
    ->addService(UserRepositoryImpl::class, singleton(object(UserRepositoryImpl::class)))
    ->addService(UserManagementImpl::class, singleton(object(UserManagementImpl::class)))
;

return [
    'aliases' => [
        UserManagement::class => UserManagementImpl::class,
        UserRepository::class => UserRepositoryImpl::class,
    ],

    'arguments' => [
        RepositoryContainer::class => [
            'repositories' => [
                UserDto::entityType() => $service(UserRepositoryImpl::class),
            ]
        ]
    ],

    'definitions' => [
    ],

    'runtimeDefinitions' => [
    ]
];
