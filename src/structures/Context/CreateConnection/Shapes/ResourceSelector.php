<?php

namespace Sunaoka\Aws\Structures\Context\CreateConnection\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<PathSegment> $path
 */
class ResourceSelector extends Shape
{
    /**
     * @param array{path: list<PathSegment>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
