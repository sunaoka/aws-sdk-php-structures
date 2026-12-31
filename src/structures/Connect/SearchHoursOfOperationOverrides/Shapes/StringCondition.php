<?php

namespace Sunaoka\Aws\Structures\Connect\SearchHoursOfOperationOverrides\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $FieldName
 * @property string|null $Value
 * @property 'STARTS_WITH'|'CONTAINS'|'EXACT'|'RELEVANCE'|null $ComparisonType
 */
class StringCondition extends Shape
{
    /**
     * @param array{
     *     FieldName?: string|null,
     *     Value?: string|null,
     *     ComparisonType?: 'STARTS_WITH'|'CONTAINS'|'EXACT'|'RELEVANCE'|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
