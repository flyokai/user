<?php

namespace Flyokai\User\User;

use Amp\Cache\Cache as AmpCache;
use Amp\Injector\Meta\ParameterAttribute\ServiceParameter;
use Flyokai\Application\Misc\CachedRepositoryTrait;
use Flyokai\DataMate\HasIdDto;
use Flyokai\User\Dto\UserSolid;

/**
 * @implements CachedRepositoryTrait<UserSolid>
 */
class UserRepositoryCached implements UserRepository
{
    use CachedRepositoryTrait {
        get as traitGet;
    }

    /**
     * @param UserRepositoryImpl $repository
     * @param AmpCache $cache
     */
    public function __construct(
        #[ServiceParameter] private UserRepository $repository,
        private AmpCache $cache
    )
    {
    }

    public function get(HasIdDto|int|string|array $entityId, mixed ...$tweaks): UserSolid
    {
        return $this->traitGet($entityId, ...$tweaks);
    }

}
