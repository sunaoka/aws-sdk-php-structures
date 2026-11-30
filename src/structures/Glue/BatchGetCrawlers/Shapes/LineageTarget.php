<?php

namespace Sunaoka\Aws\Structures\Glue\BatchGetCrawlers\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ConnectionName
 */
class LineageTarget extends Shape
{
    /**
     * @param array{ConnectionName: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
