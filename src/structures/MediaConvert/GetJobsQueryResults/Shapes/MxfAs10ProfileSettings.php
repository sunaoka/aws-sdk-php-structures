<?php

namespace Sunaoka\Aws\Structures\MediaConvert\GetJobsQueryResults\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'HIGH_HD_2014'|null $ShimName
 */
class MxfAs10ProfileSettings extends Shape
{
    /**
     * @param array{ShimName?: 'HIGH_HD_2014'|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
