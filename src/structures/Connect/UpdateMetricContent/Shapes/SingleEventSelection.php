<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateMetricContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'FIRST'|'LAST' $SelectedPosition
 * @property string|null $PositionAttribute
 */
class SingleEventSelection extends Shape
{
    /**
     * @param array{
     *     SelectedPosition: 'FIRST'|'LAST',
     *     PositionAttribute?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
