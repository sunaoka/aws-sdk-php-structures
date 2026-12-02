<?php

namespace Sunaoka\Aws\Structures\Assurance\BatchGetTask\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property TaskKey $key
 * @property string $code
 * @property string $message
 */
class BatchGetTaskError extends Shape
{
    /**
     * @param array{
     *     key: TaskKey,
     *     code: string,
     *     message: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
