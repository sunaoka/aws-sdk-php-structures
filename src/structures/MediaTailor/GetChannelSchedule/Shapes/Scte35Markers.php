<?php

namespace Sunaoka\Aws\Structures\MediaTailor\GetChannelSchedule\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ProgramStartEndMarkers|null $ProgramStartEndMarkers
 */
class Scte35Markers extends Shape
{
    /**
     * @param array{ProgramStartEndMarkers?: ProgramStartEndMarkers|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
