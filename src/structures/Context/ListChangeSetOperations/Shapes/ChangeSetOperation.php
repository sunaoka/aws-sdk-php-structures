<?php

namespace Sunaoka\Aws\Structures\Context\ListChangeSetOperations\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property PutOperation|null $put
 * @property UpdateOperation|null $update
 * @property DeleteOperation|null $delete
 */
class ChangeSetOperation extends Shape
{
    /**
     * @param array{
     *     put?: PutOperation|null,
     *     update?: UpdateOperation|null,
     *     delete?: DeleteOperation|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
