<?php

namespace Sunaoka\Aws\Structures\QConnect\CreateAIAgentVersion\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property 'SESSION_INITIALIZATION'|'BEFORE_EACH_TURN' $contextFulfillmentTiming
 * @property ContextFulfillmentConfiguration $contextFulfillmentConfiguration
 */
class DataConfiguration extends Shape
{
    /**
     * @param array{
     *     contextFulfillmentTiming: 'SESSION_INITIALIZATION'|'BEFORE_EACH_TURN',
     *     contextFulfillmentConfiguration: ContextFulfillmentConfiguration
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
