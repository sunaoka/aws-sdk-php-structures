<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetModel\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $ModelId
 * @property 'NOT_FOUND' $ErrorCode
 * @property string $Message
 */
class ModelError extends Shape
{
    /**
     * @param array{
     *     ModelId: string,
     *     ErrorCode: 'NOT_FOUND',
     *     Message: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
