<?php

namespace Flyokai\User\Console\Execution\UserUpdate;

use Amp\Injector\Meta\ParameterAttribute\FactoryParameter;
use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use CuyZ\Valinor\Mapper\MappingError;
use Flyokai\Application\Application\AbortException;
use Flyokai\Application\Console\Execution\SymfonyContext;
use Flyokai\Generic\Execution;
use Flyokai\SymfonyConsole\Input\Helper\SelectionValidator;
use Flyokai\User\Console\InputDefinition\UserUpdate\BaseTuner as MyInputDefinition;
use Flyokai\User\User\UserManagement;
use Flyokai\User\User\UserManagementImpl;
use Flyokai\User\User\UserRepository;
use Flyokai\User\User\UserRepositoryImpl;

/**
 * @implements Execution<SymfonyContext>
 */
class Base implements Execution
{
    public const SO_SKIP = 's';
    public const SO_UPDATE = 'u';
    public const SO_ABORT = 'a';
    protected SelectionValidator $soValidator;

    /**
     * @param UserManagementImpl $manager
     * @param UserRepositoryImpl $repository
     * @param \Closure(): SelectionValidator $selectionValidatorFactory
     * @param string $defaultSelectionAction
     */
    public function __construct(
        #[ServiceParameter] private readonly UserManagement               $manager,
        #[ServiceParameter] private readonly UserRepository               $repository,
        #[FactoryParameter(SelectionValidator::class)] protected \Closure $selectionValidatorFactory,
        protected string                                                  $defaultSelectionAction = self::SO_SKIP
    )
    {
        $this->soValidator = ($this->selectionValidatorFactory)([
            self::SO_SKIP => 'Skip',
            self::SO_UPDATE => 'Update',
            self::SO_ABORT => 'Abort',
        ]);
    }

    /**
     * @param SymfonyContext $context
     * @return void
     */
    public function execute(mixed $context): void
    {
        $this->_execute($context);
    }

    /**
     *
     * @throws AbortException
     * @throws MappingError
     */
    protected function _execute(SymfonyContext $context): void
    {
        $input = $context->input;
        $identity = $input->getArgument(MyInputDefinition::IDENTITY);
        $user = $this->repository->get($identity);
        $user = $user->toFragile();
        $successMessage = sprintf('User "%s" updated successfully', $identity);
        $options = [
            'role_name' => MyInputDefinition::ROLE,
            'password' => MyInputDefinition::PASS,
            'firstname' => MyInputDefinition::FNAME,
            'lastname' => MyInputDefinition::LNAME,
        ];
        $data = $context->fetchInput($options);
        if (!empty($data)) {
            $user = $user->cloneWith(...$data);
        }
        $this->manager->update($user);
        $context->output->writeln($successMessage);
    }

}
