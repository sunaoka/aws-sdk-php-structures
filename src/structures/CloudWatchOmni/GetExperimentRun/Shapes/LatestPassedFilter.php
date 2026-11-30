<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\GetExperimentRun\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $endpointArn
 */
class LatestPassedFilter extends Shape
{
    /**
     * @param array{endpointArn?: string|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
