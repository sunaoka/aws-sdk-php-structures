<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListPlanViolations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Region
 * @property int $Current
 * @property int $TargetLimit
 */
class RegionLimit extends Shape
{
    /**
     * @param array{
     *     Region: string,
     *     Current: int,
     *     TargetLimit: int
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
