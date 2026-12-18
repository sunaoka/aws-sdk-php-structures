<?php

namespace Sunaoka\Aws\Structures\ConnectCases\BatchCreateRelatedItem\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $id
 * @property FieldValueUnion $value
 * @property string|null $name
 */
class FieldValue extends Shape
{
    /**
     * @param array{
     *     id?: string|null,
     *     value: FieldValueUnion,
     *     name?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
