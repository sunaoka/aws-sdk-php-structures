<?php

namespace Sunaoka\Aws\Structures\AgentRegistryControl\UpdateRegistry\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property RecordVisibilityConfigurationPut|null $put
 * @property RecordVisibilityConfigurationDelete|null $delete
 */
class RecordVisibilityConfigurationUpdate extends Shape
{
    /**
     * @param array{
     *     put?: RecordVisibilityConfigurationPut|null,
     *     delete?: RecordVisibilityConfigurationDelete|null
     * } $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
