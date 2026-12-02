<?php

namespace Sunaoka\Aws\Structures\Context\AgenticRetrieveStream\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property int<2, 50>|null $maxIterations
 */
class StreamRetrievalConfiguration extends Shape
{
    /**
     * @param array{maxIterations?: int<2, 50>|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
