<?php

namespace Sunaoka\Aws\Structures\Context\ExecuteSql\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $glueTableArn
 */
class SqlTableReference extends Shape
{
    /**
     * @param array{glueTableArn?: string|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
