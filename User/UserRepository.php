<?php

namespace Flyokai\User\User;

use Flyokai\ApplicationCore\Exception\EntityNotFoundException;
use Flyokai\DataMate\HasIdDto;
use Flyokai\User\Dto\User;
use Flyokai\User\Dto\UserSolid;

interface UserRepository
{
    /**
     * @param User|UserSolid|positive-int|non-empty-string|non-empty-string[] $entityId
     * @param mixed ...$tweaks
     * @return UserSolid
     *
     * @throws EntityNotFoundException
     */
    public function get(HasIdDto|int|string|array $entityId, mixed ...$tweaks): UserSolid;

    /**
     * @param User|UserSolid $user
     * @param mixed ...$tweaks
     * @return static
     */
    public function save(HasIdDto $user, mixed ...$tweaks): static;

    /**
     * @param User|UserSolid|positive-int|non-empty-string $user
     * @param mixed ...$tweaks
     * @return static
     *
     * @throws EntityNotFoundException
     */
    public function delete(HasIdDto|int|string $user, mixed ...$tweaks): static;
}
