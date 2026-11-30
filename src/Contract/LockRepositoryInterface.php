<?php

namespace Engine\Lock\Contract;

use Engine\Database\Exception\CoreDatabaseException;

interface LockRepositoryInterface
{
    /**
     * @throws CoreDatabaseException
     */
    public function acquire(string $key, int $ttl = 10): bool;

    /**
     * @throws CoreDatabaseException
     */
    public function release(string $key): void;
}
