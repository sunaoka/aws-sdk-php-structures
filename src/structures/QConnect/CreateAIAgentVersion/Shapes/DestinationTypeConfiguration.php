<?php

namespace Sunaoka\Aws\Structures\QConnect\CreateAIAgentVersion\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property ContextDataDestinationConfiguration|null $contextData
 */
class DestinationTypeConfiguration extends Shape
{
    /**
     * @param array{contextData?: ContextDataDestinationConfiguration|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
