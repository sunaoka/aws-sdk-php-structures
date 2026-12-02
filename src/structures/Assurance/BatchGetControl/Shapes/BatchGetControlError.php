<?php

namespace Sunaoka\Aws\Structures\Assurance\BatchGetControl\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ControlKey $key
 * @property string $code
 * @property string $message
 */
class BatchGetControlError extends Shape
{
    /**
     * @param array{
     *     key: ControlKey,
     *     code: string,
     *     message: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
