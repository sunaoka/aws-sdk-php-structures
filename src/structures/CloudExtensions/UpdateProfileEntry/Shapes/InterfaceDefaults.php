<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\UpdateProfileEntry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property HttpInterfaceDefaults|null $http
 */
class InterfaceDefaults extends Shape
{
    /**
     * @param array{http?: HttpInterfaceDefaults|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
