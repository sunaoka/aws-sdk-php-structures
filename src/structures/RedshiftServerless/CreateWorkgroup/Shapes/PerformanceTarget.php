<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\CreateWorkgroup\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'ENABLED'|'DISABLED'|null $status
 * @property int<1, 100>|null $level
 */
class PerformanceTarget extends Shape
{
    /**
     * @param array{
     *     status?: 'ENABLED'|'DISABLED'|null,
     *     level?: int<1, 100>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
