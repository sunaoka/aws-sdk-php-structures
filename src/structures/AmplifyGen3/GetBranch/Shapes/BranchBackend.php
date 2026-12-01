<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetBranch\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $Url
 * @property 'READY'|'CREATING'|'DELETING'|'FAILED_TO_CREATE'|'PAUSING'|'PAUSED'|'RESUMING'|null $Status
 * @property BranchDatabaseConfiguration|null $DatabaseConfig
 * @property string|null $Auth
 * @property BranchDatabaseUsage|null $DatabaseUsage
 * @property BranchDatabaseConnection|null $DatabaseConnection
 */
class BranchBackend extends Shape
{
    /**
     * @param array{
     *     Url?: string|null,
     *     Status?: 'READY'|'CREATING'|'DELETING'|'FAILED_TO_CREATE'|'PAUSING'|'PAUSED'|'RESUMING'|null,
     *     DatabaseConfig?: BranchDatabaseConfiguration|null,
     *     Auth?: string|null,
     *     DatabaseUsage?: BranchDatabaseUsage|null,
     *     DatabaseConnection?: BranchDatabaseConnection|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
