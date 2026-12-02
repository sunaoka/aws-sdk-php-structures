<?php

namespace Sunaoka\Aws\Structures\AgentRegistryControl\UpdateRegistry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'PUT'|'DELETE' $change
 * @property string|null $document
 */
class PendingRecordVisibilityConfiguration extends Shape
{
    /**
     * @param array{
     *     change: 'PUT'|'DELETE',
     *     document?: string|null
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
