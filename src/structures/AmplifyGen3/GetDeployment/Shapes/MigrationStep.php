<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetDeployment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'NOT_STARTED'|'IN_PROGRESS'|'SUCCEEDED'|'FAILED' $Status
 * @property \Aws\Api\DateTimeResult|null $StartedAt
 * @property \Aws\Api\DateTimeResult|null $EndedAt
 * @property list<string>|null $AppliedMigrationNames
 * @property list<string>|null $SkippedMigrationNames
 */
class MigrationStep extends Shape
{
    /**
     * @param array{
     *     Status: 'NOT_STARTED'|'IN_PROGRESS'|'SUCCEEDED'|'FAILED',
     *     StartedAt?: \Aws\Api\DateTimeResult|null,
     *     EndedAt?: \Aws\Api\DateTimeResult|null,
     *     AppliedMigrationNames?: list<string>|null,
     *     SkippedMigrationNames?: list<string>|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
