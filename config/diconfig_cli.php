<?php

/** @var \Flyokai\Application\Bootstrap\RootBootstrap $rootBootstrap */
/** @var \Flyokai\Application\Bootstrap\ModuleBootstrap $moduleBootstrap */

use function Amp\Injector\{arguments, definitions, names, object, singleton, value};
use function Amp\Injector\{injectableFactory, compositionFactory, compositionItem};
use Flyokai\User\Console\Command\UserCreate as UserCreateCommand;
use Flyokai\User\Console\Command\UserUpdate as UserUpdateCommand;
use Flyokai\User\Console\Command\UserDelete as UserDeleteCommand;
use Flyokai\User\Console\InputDefinition\UserCreate\BaseTuner as UserCreateDefinitionBaseTuner;
use Flyokai\User\Console\Input\UserCreate\BaseTuner as UserCreateInputBaseTuner;
use Flyokai\User\Console\Execution\UserCreate\Base as UserCreateExecutionBase;
use Flyokai\User\Console\InputDefinition\UserUpdate\BaseTuner as UserUpdateDefinitionBaseTuner;
use Flyokai\User\Console\Input\UserUpdate\BaseTuner as UserUpdateInputBaseTuner;
use Flyokai\User\Console\Execution\UserUpdate\Base as UserUpdateExecutionBase;
use Flyokai\User\Console\InputDefinition\UserDelete\BaseTuner as UserDeleteDefinitionBaseTuner;
use Flyokai\User\Console\Execution\UserDelete\Base as UserDeleteExecutionBase;

$diConfig = $rootBootstrap->getDiConfig();

$service = $diConfig->getService(...);
$definition = $diConfig->getDefinition(...);

$diConfig
    ->addCommandDefinitions('command:user-create', UserCreateCommand::class)
    ->addCommandDefinitions('command:user-update', UserUpdateCommand::class)
    ->addCommandDefinitions('command:user-delete', UserDeleteCommand::class)
;

return [
    'aliases' => [
    ],

    'arguments' => [
        'cli:command:loader' => [
            'commands' => [
                'user:create' => $definition('command:user-create'),
                'user:update' => $definition('command:user-update'),
                'user:delete' => $definition('command:user-delete'),
            ]
        ],
        'command:user-create:definition:tuner' => [
            'items' => [
                'base' => compositionItem(object(UserCreateDefinitionBaseTuner::class)),
            ]
        ],
        'command:user-create:input:tuner' => [
            'items' => [
                'base' => compositionItem(object(UserCreateInputBaseTuner::class)),
            ]
        ],
        'command:user-create:execution' => [
            'items' => [
                'base' => compositionItem(object(UserCreateExecutionBase::class)),
            ]
        ],
        'command:user-update:definition:tuner' => [
            'items' => [
                'base' => compositionItem(object(UserUpdateDefinitionBaseTuner::class)),
            ]
        ],
        'command:user-update:input:tuner' => [
            'items' => [
                'base' => compositionItem(object(UserUpdateInputBaseTuner::class)),
            ]
        ],
        'command:user-update:execution' => [
            'items' => [
                'base' => compositionItem(object(UserUpdateExecutionBase::class)),
            ]
        ],
        'command:user-delete:definition:tuner' => [
            'items' => [
                'base' => compositionItem(object(UserDeleteDefinitionBaseTuner::class)),
            ]
        ],
        'command:user-delete:execution' => [
            'items' => [
                'base' => compositionItem(object(UserDeleteExecutionBase::class)),
            ]
        ],
    ],

    'definitions' => [
    ],

    'runtimeDefinitions' => [
    ]
];
