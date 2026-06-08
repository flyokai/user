<?php

namespace Flyokai\User\User;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use CuyZ\Valinor\MapperBuilder;
use Flyokai\ApplicationCore\Base\AbstractRepository;
use Flyokai\ApplicationCore\DB\InfraConnectionPool;
use Flyokai\DataMate\HasIdDto;
use Flyokai\User\Dto\User;
use Flyokai\User\Dto\UserSolid;
use Flyokai\User\Setup\TableName;

class UserRepositoryImpl extends AbstractRepository implements UserRepository
{
    public function __construct(
        #[ServiceParameter] InfraConnectionPool $connectionPool,
        MapperBuilder $mapperBuilder = new MapperBuilder
    ) {
        parent::__construct($connectionPool, $mapperBuilder);
    }

    public function tableName(): string
    {
        return TableName::USER->value;
    }

    public function entityType(): string
    {
        return User::entityType();
    }

    public function dtoClassName(bool $solid=false): string
    {
        return $solid ? UserSolid::class : User::class;
    }

    public function get(HasIdDto|int|string|array $entityId, mixed ...$tweaks): UserSolid
    {
        return parent::get($entityId);
    }
}
