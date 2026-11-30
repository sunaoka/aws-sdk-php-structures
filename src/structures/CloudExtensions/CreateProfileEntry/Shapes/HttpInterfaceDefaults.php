<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\CreateProfileEntry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property Authentication|null $authentication
 */
class HttpInterfaceDefaults extends Shape
{
    /**
     * @param array{authentication?: Authentication|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
