<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\GetApp\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property \Aws\Api\DateTimeResult|null $LastUsedAt
 * @property double|null $MonthlyBackendCapacityUnitHours
 */
class BackendDatabaseUsage extends Shape
{
    /**
     * @param array{
     *     LastUsedAt?: \Aws\Api\DateTimeResult|null,
     *     MonthlyBackendCapacityUnitHours?: double|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
