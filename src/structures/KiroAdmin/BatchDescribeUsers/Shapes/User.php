<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\BatchDescribeUsers\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $userId
 * @property string|null $name
 * @property Name|null $fullName
 */
class User extends Shape
{
    /**
     * @param array{
     *     userId: string,
     *     name?: string|null,
     *     fullName?: Name|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
