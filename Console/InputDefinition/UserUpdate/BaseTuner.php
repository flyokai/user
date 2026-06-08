<?php

namespace Flyokai\User\Console\InputDefinition\UserUpdate;

use Flyokai\Generic\State;
use Flyokai\Generic\Tuner;
use Flyokai\SymfonyConsole\InputDefinition\DefinitionState;
use Flyokai\SymfonyConsole\InputDefinition\RequiredArgument;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputDefinition;
use Symfony\Component\Console\Input\InputOption;

/**
 * @implements Tuner<InputDefinition>
 */
class BaseTuner implements Tuner
{
    public const IDENTITY ='identity';
    public const ROLE = 'role';
    public const PASS = 'pass';
    public const FNAME = 'fname';
    public const LNAME = 'lname';
    /**
     * @param DefinitionState $state
     * @return DefinitionState
     */
    public function tune(State $state): State
    {
        $inputDefinition = $state->get();
        $inputDefinition->addArgument(new RequiredArgument(
            name: self::IDENTITY,
            mode: InputArgument::REQUIRED,
            description: 'User username or email',
            inputRequired: true,
        ));
        $inputDefinition->addOption(new InputOption(
            name: self::ROLE,
            shortcut: null,
            mode: InputOption::VALUE_REQUIRED,
            description: 'User acl role',
            default: null,
        ));
        $inputDefinition->addOption(new InputOption(
            name: self::PASS,
            shortcut: null,
            mode: InputOption::VALUE_OPTIONAL,
            description: 'User password',
            default: null
        ));
        $inputDefinition->addOption(new InputOption(
            name: self::FNAME,
            shortcut: null,
            mode: InputOption::VALUE_REQUIRED,
            description: 'User firstname',
            default: null,
        ));
        $inputDefinition->addOption(new InputOption(
            name: self::LNAME,
            shortcut: null,
            mode: InputOption::VALUE_REQUIRED,
            description: 'User lastname',
            default: null,
        ));
        return $state;
    }
}
