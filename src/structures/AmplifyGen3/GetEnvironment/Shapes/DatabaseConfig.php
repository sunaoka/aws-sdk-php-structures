<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $MaxBackendCapacityUnits
 * @property int|null $BackupRetentionDays
 */
class DatabaseConfig extends Shape
{
    /**
     * @param array{
     *     MaxBackendCapacityUnits?: int|null,
     *     BackupRetentionDays?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
