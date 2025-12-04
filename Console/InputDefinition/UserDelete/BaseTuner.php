<?php

namespace Flyokai\User\Console\InputDefinition\UserDelete;

use Flyokai\Generic\State;
use Flyokai\Generic\Tuner;
use Flyokai\SymfonyConsole\InputDefinition\DefinitionState;
use Flyokai\SymfonyConsole\InputDefinition\RequiredArgument;
use Symfony\Component\Console\Input\InputArgument;
use Symfony\Component\Console\Input\InputDefinition;

/**
 * @implements Tuner<InputDefinition>
 */
class BaseTuner implements Tuner
{
    public const IDENTITY ='identity';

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
        return $state;
    }
}
