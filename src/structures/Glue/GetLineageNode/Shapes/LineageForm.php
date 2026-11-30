<?php

namespace Sunaoka\Aws\Structures\Glue\GetLineageNode\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $TypeName
 * @property string|null $Content
 */
class LineageForm extends Shape
{
    /**
     * @param array{
     *     TypeName?: string|null,
     *     Content?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
