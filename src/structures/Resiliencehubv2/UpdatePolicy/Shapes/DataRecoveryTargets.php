<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\UpdatePolicy\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, 129600>|null $timeBetweenBackupsInMinutes
 */
class DataRecoveryTargets extends Shape
{
    /**
     * @param array{timeBetweenBackupsInMinutes?: int<0, 129600>|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
