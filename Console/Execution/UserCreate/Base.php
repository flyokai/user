<?php

namespace Flyokai\User\Console\Execution\UserCreate;

use Amp\Injector\Meta\ParameterAttribute\FactoryParameter;
use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use CuyZ\Valinor\Mapper\MappingError;
use Flyokai\Application\Application\AbortException;
use Flyokai\Application\Console\Execution\SymfonyContext;
use Flyokai\ApplicationCore\Exception\EntityNotFoundException;
use Flyokai\Generic\Execution;
use Flyokai\SymfonyConsole\Input\Helper\SelectionValidator;
use Flyokai\SymfonyConsole\Input\QuestionFactory;
use Flyokai\User\Console\InputDefinition\UserCreate\BaseTuner as MyInputDefinition;
use Flyokai\User\Dto\User;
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
        $username = $input->getOption(MyInputDefinition::UNAME);
        $successMessage = sprintf('User "%s" created successfully', $username);
        $options = [
            'username' => MyInputDefinition::UNAME,
            'email' => MyInputDefinition::EMAIL,
            'role_name' => MyInputDefinition::ROLE,
            'password' => MyInputDefinition::PASS,
            'firstname' => MyInputDefinition::FNAME,
            'lastname' => MyInputDefinition::LNAME,
        ];
        $data = $context->fetchInput($options);
        $inputUser = User::fromArray($data);
        try {
            $user = $this->repository->get($inputUser);
        } catch (EntityNotFoundException $e) {}
        if (isset($user)) {
            $action = $this->defaultSelectionAction;
            if ($input->isInteractive()) {
                $amplifiers['validator'] = $this->soValidator->validate(...);
                $action = $context->question->ask($input, $context->output, QuestionFactory::requiredQuestion(
                    sprintf('User "%s" already exists: %s?', $username, $this->soValidator->selectionString()),
                    amplifiers: $amplifiers
                ));
            }
            if ($action=='s') {
                return;
            } elseif ($action=='a') {
                throw AbortException::userAbort();
            } else {
                $successMessage = sprintf('User "%s" updated successfully', $username);
            }
        }
        $this->manager->saveInput($data);
        $context->output->writeln($successMessage);
    }

}
