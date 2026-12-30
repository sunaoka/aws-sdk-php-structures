<?php

namespace Sunaoka\Aws\Structures\Connect\UpdateMetricContent\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $Attribute
 * @property RelatedEventSourceAttributeCondition $Condition
 */
class RelatedEventSourceCondition extends Shape
{
    /**
     * @param array{
     *     Attribute: string,
     *     Condition: RelatedEventSourceAttributeCondition
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
