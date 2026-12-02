<?php

namespace Sunaoka\Aws\Structures\Context\UpdateConnection\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<ResourceSelector>|null $selectors
 */
class DataSourceScope extends Shape
{
    /**
     * @param array{selectors?: list<ResourceSelector>|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
