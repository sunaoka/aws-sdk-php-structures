<?php

namespace Sunaoka\Aws\Structures\Context\ExecuteSql\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property SqlQuery|null $sql
 */
class SqlDataQuery extends Shape
{
    /**
     * @param array{sql?: SqlQuery|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
