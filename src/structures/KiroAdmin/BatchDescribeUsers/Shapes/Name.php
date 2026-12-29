<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\BatchDescribeUsers\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $familyName
 * @property string|null $givenName
 */
class Name extends Shape
{
    /**
     * @param array{
     *     familyName?: string|null,
     *     givenName?: string|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
