<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\UpdateProfileEntry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string|null $executionRole
 * @property InterfaceDefaults|null $interfaceDefaults
 */
class ExtensionDefaults extends Shape
{
    /**
     * @param array{
     *     executionRole?: string|null,
     *     interfaceDefaults?: InterfaceDefaults|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
