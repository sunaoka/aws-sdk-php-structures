<?php

namespace Sunaoka\Aws\Structures\AgentRegistryControl\UpdateRegistry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property CurrentRecordVisibilityConfiguration|null $current
 * @property PendingRecordVisibilityConfiguration|null $pending
 */
class RecordVisibilityConfigurationState extends Shape
{
    /**
     * @param array{
     *     current?: CurrentRecordVisibilityConfiguration|null,
     *     pending?: PendingRecordVisibilityConfiguration|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
