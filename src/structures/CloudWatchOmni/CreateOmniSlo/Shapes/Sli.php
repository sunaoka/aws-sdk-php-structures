<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateOmniSlo\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property SliEvents|null $events
 * @property SliPeriods|null $periods
 */
class Sli extends Shape
{
    /**
     * @param array{
     *     events?: SliEvents|null,
     *     periods?: SliPeriods|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
