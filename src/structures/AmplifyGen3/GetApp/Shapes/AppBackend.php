<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $MigrationsDirectory
 * @property 'READY'|'CREATING'|'DELETING'|'PAUSING'|'PAUSED'|'RESUMING'|null $Status
 * @property BackendDatabaseUsage|null $DatabaseUsage
 */
class AppBackend extends Shape
{
    /**
     * @param array{
     *     MigrationsDirectory?: string|null,
     *     Status?: 'READY'|'CREATING'|'DELETING'|'PAUSING'|'PAUSED'|'RESUMING'|null,
     *     DatabaseUsage?: BackendDatabaseUsage|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
