<?php

namespace Flyokai\User\Dto;

use Flyokai\DataMate\Fragile;
use Flyokai\DataMate\HasAltId;
use Flyokai\DataMate\HasIdDto;

class User implements HasIdDto, HasAltId, Fragile
{
    use UserTrait;
    use \Flyokai\DataMate\Helper\Fragile;
    private string $solidClassName = UserSolid::class;
    public function __construct(
        public readonly string  $username,
        public readonly string  $email,
        public readonly ?string $created = null,
        public readonly ?string $updated = null,
        public readonly ?int    $user_id = null,
        public readonly ?int    $role_id = null,
        public readonly ?string $role_name = null,
        public readonly ?string $password_hash = null,
        public readonly ?string $password = null,
        public readonly ?string $firstname = null,
        public readonly ?string $lastname = null,
    )
    {
    }

}
