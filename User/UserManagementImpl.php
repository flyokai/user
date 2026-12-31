<?php

namespace Flyokai\User\User;

use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use CuyZ\Valinor\Mapper\MappingError;
use Flyokai\Application\Acl\RoleRepository;
use Flyokai\Application\Acl\RoleRepositoryImpl;
use Flyokai\Application\Application\Crypt\Hash as CryptHash;
use Flyokai\Application\Application\Crypt\HashImpl as CryptHashImpl;
use Flyokai\DataMate\ValidationException;
use Flyokai\User\Dto\User;
use Flyokai\User\Dto\UserSolid;
use Random\RandomException;

class UserManagementImpl implements UserManagement
{
    /**
     * @param UserRepositoryImpl $repository
     * @param RoleRepositoryImpl $roleRepository
     * @param CryptHashImpl $cryptHash
     */
    public function __construct(
        #[ServiceParameter] private readonly UserRepository $repository,
        #[ServiceParameter] private readonly RoleRepository $roleRepository,
        #[ServiceParameter] private readonly CryptHash      $cryptHash,
    )
    {
    }

    /**
     * @param array<string|int, mixed> $data
     * @return self
     *
     * @throws ValidationException
     * @throws RandomException
     * @throws MappingError
     */
    public function saveInput(array $data): self
    {
        $roleId = $data['role_id'] ?? $data['role_name'];
        $data['role_id'] = $this->roleRepository->get($roleId)->id();
        unset($data['role_name']);
        User::validatePassword($data['password']);
        User::validateEmail($data['email']);
        User::validateUsername($data['username']);
        $data['password_hash'] = $this->cryptHash->hash($data['password']);
        /** @var User $user */
        $user = User::fromArray($data);
        $this->repository->save($user);
        return $this;
    }

    public function update(User|UserSolid $user): self
    {
        if ($user->password !== null) {
            User::validatePassword($user->password);
            $user = $user->with(password_hash: $this->cryptHash->hash($user->password));
        }
        if ($user->role_name !== null) {
            $roleId = $this->roleRepository->get($user->role_name)->id();
            $user = $user->with(role_id: $roleId, role_name: null);
        }
        $this->repository->save($user);
        return $this;
    }

}
