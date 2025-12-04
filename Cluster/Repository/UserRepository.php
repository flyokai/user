<?php

namespace Flyokai\User\Cluster\Repository;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use Flyokai\Application\Cluster\Repository\RepositoryTrait;
use Flyokai\Application\Cluster\Worker\Channel\MessageHandler as WorkerMessageHandler;
use Flyokai\DataMate\HasIdDto;
use Flyokai\User\Dto\User;
use Flyokai\User\Dto\UserSolid;

class UserRepository implements \Flyokai\User\User\UserRepository
{
    use RepositoryTrait {
        get as traitGet;
    }

    public function __construct(
        #[ServiceParameter] private WorkerMessageHandler $messageHandler
    )
    {
    }

    public function entityType(): string
    {
        return User::entityType();
    }

    public function get(HasIdDto|int|string|array $entityId, mixed ...$tweaks): UserSolid
    {
        return $this->traitGet($entityId, ...$tweaks);
    }
}
