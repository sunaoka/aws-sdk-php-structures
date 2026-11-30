<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\GetExtension\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property list<Setting>|null $settings
 * @property list<Capability>|null $capabilities
 * @property list<InterfaceShape>|null $interfaces
 */
class ExtensionConfiguration extends Shape
{
    /**
     * @param array{
     *     settings?: list<Setting>|null,
     *     capabilities?: list<Capability>|null,
     *     interfaces?: list<InterfaceShape>|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
