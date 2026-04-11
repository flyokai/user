<?php

namespace Flyokai\User\Dto;

use Flyokai\Application\Dto\Acl\RoleSolid;
use Flyokai\DataMate\HasAltId;
use Flyokai\DataMate\HasIdDto;
use Flyokai\DataMate\Solid;
use Flyokai\DbSchema\Attribute\Column;
use Flyokai\DbSchema\Attribute\ForeignKey;
use Flyokai\DbSchema\Attribute\PrimaryKey;
use Flyokai\DbSchema\Attribute\Table;
use Flyokai\DbSchema\Attribute\UniqueKey;

#[Table(name: 'flyok_user')]
#[UniqueKey(name: 'FLYOK_USER__EMAIL', columns: ['email'])]
#[UniqueKey(name: 'FLYOK_USER__USERNAME', columns: ['username'])]
#[ForeignKey(
    name: 'FLYOK_USER_ROLE_ID__FLYOK_ACL_ROLE_ID',
    columns: ['role_id'],
    referencesDto: RoleSolid::class,
    referencesColumns: ['role_id'],
    onDelete: ForeignKey::RESTRICT,
    onUpdate: ForeignKey::CASCADE,
)]
class UserSolid implements HasIdDto, HasAltId, Solid
{
    use UserTrait;
    use \Flyokai\DataMate\Helper\Solid;
    private string $draftClassName = User::class;
    public function __construct(
        #[Column(length: 32)]
        public readonly string  $username,
        #[Column(length: 128)]
        public readonly string  $email,
        #[Column(type: 'timestamp', defaultExpression: 'CURRENT_TIMESTAMP')]
        public readonly string  $created,
        #[Column(type: 'timestamp', defaultExpression: 'CURRENT_TIMESTAMP', onUpdateExpression: 'CURRENT_TIMESTAMP')]
        public readonly string  $updated,
        #[PrimaryKey(autoIncrement: true)]
        public readonly int     $user_id,
        #[Column(unsigned: true)]
        public readonly int     $role_id,
        #[Column(length: 255)]
        public readonly string  $password_hash,
        #[Column(length: 32)]
        public readonly ?string $firstname = null,
        #[Column(length: 32)]
        public readonly ?string $lastname = null,
    )
    {
    }

}
