<?php

/** @var \Flyokai\Application\Bootstrap\RootBootstrap $rootBootstrap */
/** @var \Flyokai\Application\Bootstrap\ModuleBootstrap $moduleBootstrap */

use Flyokai\Application\Setup\StepContainer;
use Amp\Injector\Composition\CompositionOrdered;
use function Amp\Injector\{arguments, compositionFactory, definitions, names, object, singleton, value, compositionItem};
use Flyokai\User\Setup\Install\Db\UserTables as InstallDbUserTables;

$currentPackage = $rootBootstrap->currentPackage();

$diConfig = $rootBootstrap->getDiConfig();

$service = $diConfig->getService(...);
$definition = $diConfig->getDefinition(...);

$diConfig
    ->addSetupDbPackageStep($currentPackage)
;

return [
    'aliases' => [
    ],

    'arguments' => [
        "install:db:$currentPackage" => [
            'steps' => [
                'userTables' => compositionItem(object(InstallDbUserTables::class)),
            ]
        ],
        /*"upgrade:db:$currentPackage" => [
            'steps' => [
            ]
        ]*/
    ],

    'definitions' => [
    ],

    'runtimeDefinitions' => [
    ]
];
