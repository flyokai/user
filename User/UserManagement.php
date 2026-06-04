<?php

namespace Flyokai\User\User;

use CuyZ\Valinor\Mapper\MappingError;
use Flyokai\User\Dto\User;
use Flyokai\User\Dto\UserSolid;

interface UserManagement
{
    /**
     * @param array<string|int, mixed> $data
     * @return self
     *
     * @throws MappingError
     */
    public function saveInput(array $data): self;

    public function update(User|UserSolid $user): self;
}
