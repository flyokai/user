<?php

/** @var \Flyokai\Application\Bootstrap\RootBootstrap $rootBootstrap */
/** @var \Flyokai\Application\Bootstrap\ModuleBootstrap $moduleBootstrap */

use function Amp\Injector\{arguments, definitions, names, object, singleton, value};
use function Amp\Injector\{injectableFactory, compositionFactory, compositionItem};

$diConfig = $rootBootstrap->getDiConfig();

return [
    'aliases' => [
    ],

    'arguments' => [
        'acl:resource:input' => [
            'resources' => [
                'user' => [
                    'label' => 'User'
                ]
            ]
        ]
    ],

    'definitions' => [
    ],

    'runtimeDefinitions' => [
    ]
];
