<?php

namespace Sunaoka\Aws\Structures\AgentRegistryControl\UpdateRegistry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $document
 * @property string $revision
 */
class CurrentRecordVisibilityConfiguration extends Shape
{
    /**
     * @param array{
     *     document: string,
     *     revision: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
