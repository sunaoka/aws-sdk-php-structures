<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\GetExtension\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 */
class InterfaceShape extends Shape
{
    /**
     * @param array{id: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
