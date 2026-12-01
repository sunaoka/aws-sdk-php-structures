<?php

namespace Sunaoka\Aws\Structures\DLM\CreateLifecyclePolicy\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<1, max> $Interval
 * @property 'HOURS'|'DAYS' $IntervalUnit
 */
class CopyInterval extends Shape
{
    /**
     * @param array{
     *     Interval: int<1, max>,
     *     IntervalUnit: 'HOURS'|'DAYS'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
