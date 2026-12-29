<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\BatchDescribeGroups\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $groupId
 * @property string|null $name
 */
class Group extends Shape
{
    /**
     * @param array{
     *     groupId: string,
     *     name?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
