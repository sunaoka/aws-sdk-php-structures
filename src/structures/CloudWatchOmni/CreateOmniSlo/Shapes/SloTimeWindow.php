<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateOmniSlo\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property SloRollingWindow|null $rolling
 * @property SloCalendarWindow|null $calendar
 */
class SloTimeWindow extends Shape
{
    /**
     * @param array{
     *     rolling?: SloRollingWindow|null,
     *     calendar?: SloCalendarWindow|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
