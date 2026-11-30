<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateOmniSlo\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'GT'|'LT'|'GTE'|'LTE' $comparator
 * @property double $threshold
 */
class SliPeriodCondition extends Shape
{
    /**
     * @param array{
     *     comparator: 'GT'|'LT'|'GTE'|'LTE',
     *     threshold: double
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
