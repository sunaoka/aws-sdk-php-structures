<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateOmniSlo\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'EVENTS'|'PERIODS' $unit
 * @property double|null $total
 * @property double|null $consumed
 */
class SloErrorBudget extends Shape
{
    /**
     * @param array{
     *     unit: 'EVENTS'|'PERIODS',
     *     total?: double|null,
     *     consumed?: double|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
