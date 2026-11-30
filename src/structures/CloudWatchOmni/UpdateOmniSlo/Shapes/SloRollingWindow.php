<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\UpdateOmniSlo\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int $days
 */
class SloRollingWindow extends Shape
{
    /**
     * @param array{days: int} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
