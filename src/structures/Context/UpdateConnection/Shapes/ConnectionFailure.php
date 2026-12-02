<?php

namespace Sunaoka\Aws\Structures\Context\UpdateConnection\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'GLUE_CONNECTION_UNAVAILABLE' $code
 * @property string $message
 */
class ConnectionFailure extends Shape
{
    /**
     * @param array{
     *     code: 'GLUE_CONNECTION_UNAVAILABLE',
     *     message: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
