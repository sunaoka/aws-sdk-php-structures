<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetAppInfraCostSummary\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $key
 * @property string $cost
 */
class CostGroup extends Shape
{
    /**
     * @param array{
     *     key: string,
     *     cost: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
