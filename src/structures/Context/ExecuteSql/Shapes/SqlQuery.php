<?php

namespace Sunaoka\Aws\Structures\Context\ExecuteSql\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $statement
 * @property list<SqlTableReference> $tables
 */
class SqlQuery extends Shape
{
    /**
     * @param array{
     *     statement: string,
     *     tables: list<SqlTableReference>
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
