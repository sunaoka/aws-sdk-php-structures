<?php

namespace Sunaoka\Aws\Structures\DSQL\CreateCluster\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property \Aws\Api\DateTimeResult|null $earliestRecoverableTime
 * @property int<0, 35> $recoveryPeriodInDays
 * @property \Aws\Api\DateTimeResult|null $recoverableUntil
 */
class RecoveryDetails extends Shape
{
    /**
     * @param array{
     *     earliestRecoverableTime?: \Aws\Api\DateTimeResult|null,
     *     recoveryPeriodInDays: int<0, 35>,
     *     recoverableUntil?: \Aws\Api\DateTimeResult|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
