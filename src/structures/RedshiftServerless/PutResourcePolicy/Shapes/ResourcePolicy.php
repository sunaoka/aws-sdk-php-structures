<?php

namespace Sunaoka\Aws\Structures\RedshiftServerless\PutResourcePolicy\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $resourceArn
 * @property string|null $policy
 */
class ResourcePolicy extends Shape
{
    /**
     * @param array{
     *     resourceArn?: string|null,
     *     policy?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
