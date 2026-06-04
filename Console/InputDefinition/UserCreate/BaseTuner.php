<?php

namespace Flyokai\User\Console\InputDefinition\UserCreate;

use Flyokai\Generic\State;
use Flyokai\Generic\Tuner;
use Flyokai\SymfonyConsole\InputDefinition\DefinitionState;
use Flyokai\SymfonyConsole\InputDefinition\RequiredOption;
use Flyokai\User\Dto\User;
use Symfony\Component\Console\Input\InputDefinition;
use Symfony\Component\Console\Input\InputOption;

/**
 * @implements Tuner<InputDefinition>
 */
class BaseTuner implements Tuner
{
    public const UNAME = 'uname';
    public const EMAIL = 'email';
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
        $inputDefinition->addOption(new RequiredOption(
            name: self::UNAME,
            shortcut: null,
            mode: InputOption::VALUE_REQUIRED,
            description: 'User username',
            default: null,
            questionAmplifiers: [
                'input' => [
                    'hidden' => true,
                    'hiddenFallback' => true,
                    'validator' => User::validateUsername(...)
                ],
            ],
        ));
        $inputDefinition->addOption(new RequiredOption(
            name: self::EMAIL,
            shortcut: null,
            mode: InputOption::VALUE_REQUIRED,
            description: 'User email',
            default: null,
            questionAmplifiers: [
                'input' => [
                    'hidden' => true,
                    'hiddenFallback' => true,
                    'validator' => User::validateEmail(...)
                ],
            ],
        ));
        $inputDefinition->addOption(new RequiredOption(
            name: self::ROLE,
            shortcut: null,
            mode: InputOption::VALUE_REQUIRED,
            description: 'User acl role',
            default: null,
        ));
        $inputDefinition->addOption(new RequiredOption(
            name: self::PASS,
            shortcut: null,
            mode: InputOption::VALUE_REQUIRED,
            description: 'User password',
            default: false,
            questionAmplifiers: [
                'input' => [
                    'hidden' => true,
                    'hiddenFallback' => true,
                    'validator' => User::validatePassword(...)
                ],
            ],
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
