<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateOmniSlo\Shapes;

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
