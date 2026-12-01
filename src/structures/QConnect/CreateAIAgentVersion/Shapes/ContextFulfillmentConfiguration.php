<?php

namespace Sunaoka\Aws\Structures\QConnect\CreateAIAgentVersion\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property DataRequestFulfillmentConfiguration|null $dataRequestFulfillmentConfiguration
 */
class ContextFulfillmentConfiguration extends Shape
{
    /**
     * @param array{dataRequestFulfillmentConfiguration?: DataRequestFulfillmentConfiguration|null} $args
     */
    public function __construct(array $args = [])
    {
        $this->__data = $args;
    }
}
