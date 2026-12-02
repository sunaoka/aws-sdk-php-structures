<?php

namespace Sunaoka\Aws\Structures\Context\UpdateAgentContext\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<Filter>|null $filters
 */
class DataFilter extends Shape
{
    /**
     * @param array{filters?: list<Filter>|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
