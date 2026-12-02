<?php

namespace Sunaoka\Aws\Structures\Context\ExecuteSql\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<SqlValue> $values
 */
class SqlRow extends Shape
{
    /**
     * @param array{values: list<SqlValue>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
