<?php

namespace Sunaoka\Aws\Structures\Rds\DeleteBranch\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property double|null $MaxCapacity
 * @property int|null $SecondsUntilAutoPause
 */
class BranchScalingConfiguration extends Shape
{
    /**
     * @param array{
     *     MaxCapacity?: double|null,
     *     SecondsUntilAutoPause?: int|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
