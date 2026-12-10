<?php

namespace Sunaoka\Aws\Structures\MediaTailor\GetChannelSchedule\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<0, 17> $SegmentationUpidType
 * @property string $SegmentationUpid
 */
class ProgramStartEndMarkers extends Shape
{
    /**
     * @param array{
     *     SegmentationUpidType: int<0, 17>,
     *     SegmentationUpid: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
