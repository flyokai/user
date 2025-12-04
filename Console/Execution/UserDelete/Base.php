<?php

namespace Flyokai\User\Console\Execution\UserDelete;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use Flyokai\Application\Console\Execution\SymfonyContext;
use Flyokai\Generic\Execution;
use Flyokai\User\Console\InputDefinition\UserDelete\BaseTuner;
use Flyokai\User\User\UserRepository;
use Flyokai\User\User\UserRepositoryImpl;

/**
 * @implements Execution<SymfonyContext>
 */
class Base implements Execution
{
    /**
     * @param UserRepositoryImpl $repository
     */
    public function __construct(
        #[ServiceParameter] private UserRepository $repository,
    )
    {
    }

    /**
     * @param SymfonyContext $context
     * @return void
     */
    public function execute(mixed $context): void
    {
        $this->_execute($context);
    }

    protected function _execute(SymfonyContext $context): void
    {
        $identity = $context->input->getArgument(BaseTuner::IDENTITY);
        $this->repository->delete($identity);
        $context->output->writeln(sprintf('The user "%s" deleted successfully.', $identity));
    }

}
