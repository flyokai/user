<?php

/** @var \Flyokai\Application\Bootstrap\RootBootstrap $rootBootstrap */
/** @var \Flyokai\Application\Bootstrap\ModuleBootstrap $moduleBootstrap */

use Flyokai\ApplicationCore\Setup\StepContainer;
use Amp\Injector\Composition\CompositionOrdered;
use function Amp\Injector\{arguments, compositionFactory, definitions, names, object, singleton, value, compositionItem};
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
