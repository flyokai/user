<?php

namespace Flyokai\User\Dto;

use Flyokai\DataMate\HasAltId;
use Flyokai\DataMate\HasIdDto;
use Flyokai\DataMate\Solid;

class UserSolid implements HasIdDto, HasAltId, Solid
{
    use UserTrait;
    use \Flyokai\DataMate\Helper\Solid;
    private string $fragileClassName = User::class;
    public function __construct(
        public readonly string  $username,
        public readonly string  $email,
        public readonly string  $created,
        public readonly string  $updated,
        public readonly int     $user_id,
        public readonly int     $role_id,
        public readonly string  $password_hash,
        public readonly ?string $firstname = null,
        public readonly ?string $lastname = null,
    )
    {
    }

}
