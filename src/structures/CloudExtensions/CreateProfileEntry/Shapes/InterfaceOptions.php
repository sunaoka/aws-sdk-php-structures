<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\CreateProfileEntry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property HttpInterfaceOptions|null $http
 */
class InterfaceOptions extends Shape
{
    /**
     * @param array{http?: HttpInterfaceOptions|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
