<?php

namespace Sunaoka\Aws\Structures\Context\AgenticRetrieve\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<2, 50>|null $maxIterations
 */
class RetrievalConfiguration extends Shape
{
    /**
     * @param array{maxIterations?: int<2, 50>|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
