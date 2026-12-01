<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetBranch\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int|null $StorageBytes
 * @property int|null $Connections
 * @property \Aws\Api\DateTimeResult|null $LastUsedAt
 * @property \Aws\Api\DateTimeResult|null $SampledAt
 * @property double|null $MonthlyBackendCapacityUnitHours
 */
class BranchDatabaseUsage extends Shape
{
    /**
     * @param array{
     *     StorageBytes?: int|null,
     *     Connections?: int|null,
     *     LastUsedAt?: \Aws\Api\DateTimeResult|null,
     *     SampledAt?: \Aws\Api\DateTimeResult|null,
     *     MonthlyBackendCapacityUnitHours?: double|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
