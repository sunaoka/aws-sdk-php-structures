<?php

namespace Sunaoka\Aws\Structures\Connect\DescribeTestCase\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<1, 50>|null $MaxTurns
 */
class ScenarioStopConditions extends Shape
{
    /**
     * @param array{MaxTurns?: int<1, 50>|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
