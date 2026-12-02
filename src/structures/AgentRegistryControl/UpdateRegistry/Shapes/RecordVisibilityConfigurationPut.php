<?php

namespace Sunaoka\Aws\Structures\AgentRegistryControl\UpdateRegistry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $document
 * @property string|null $revision
 */
class RecordVisibilityConfigurationPut extends Shape
{
    /**
     * @param array{
     *     document: string,
     *     revision?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
