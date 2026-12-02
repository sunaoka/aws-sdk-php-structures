<?php

namespace Sunaoka\Aws\Structures\Continuum\UpdateEnvironment\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, 1000> $maxIssuesPerScan
 */
class IssueBudget extends Shape
{
    /**
     * @param array{maxIssuesPerScan: int<0, 1000>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
