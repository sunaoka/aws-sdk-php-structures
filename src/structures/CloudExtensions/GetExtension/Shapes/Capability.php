<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\GetExtension\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 * @property string $purpose
 * @property bool|null $required
 * @property CapabilityDefinition $definition
 */
class Capability extends Shape
{
    /**
     * @param array{
     *     id: string,
     *     purpose: string,
     *     required?: bool|null,
     *     definition: CapabilityDefinition
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
