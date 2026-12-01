<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListPlanViolations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Arn
 * @property string $Region
 * @property int $Current
 * @property int $TargetLimit
 */
class AppLimit extends Shape
{
    /**
     * @param array{
     *     Arn: string,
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
