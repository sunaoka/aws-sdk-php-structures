<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<1, 256>|null $MaxBackendCapacityUnits
 * @property int<1, 35>|null $BackupRetentionDays
 */
class DatabaseConfigRequest extends Shape
{
    /**
     * @param array{
     *     MaxBackendCapacityUnits?: int<1, 256>|null,
     *     BackupRetentionDays?: int<1, 35>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
