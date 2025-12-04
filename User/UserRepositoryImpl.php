<?php

namespace Flyokai\User\User;

use Flyokai\Application\Base\AbstractRepository;
use Flyokai\DataMate\HasIdDto;
use Flyokai\User\Dto\User;
use Flyokai\User\Dto\UserSolid;
use Flyokai\User\Setup\TableName;

class UserRepositoryImpl extends AbstractRepository implements UserRepository
{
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
