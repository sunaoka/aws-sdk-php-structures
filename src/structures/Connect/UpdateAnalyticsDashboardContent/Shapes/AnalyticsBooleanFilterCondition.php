<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateAnalyticsDashboardContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Key
 * @property 'IS_TRUE'|'IS_FALSE' $Comparison
 */
class AnalyticsBooleanFilterCondition extends Shape
{
    /**
     * @param array{
     *     Key: string,
     *     Comparison: 'IS_TRUE'|'IS_FALSE'
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
