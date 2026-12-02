<?php

namespace Sunaoka\Aws\Structures\Context\AgenticRetrieveStream\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $id
 * @property \Aws\Api\DateTimeResult $occurredAt
 * @property AgenticRetrieveTraceEventAttributes $attributes
 */
class AgenticRetrieveTraceEvent extends Shape
{
    /**
     * @param array{
     *     id: string,
     *     occurredAt: \Aws\Api\DateTimeResult,
     *     attributes: AgenticRetrieveTraceEventAttributes
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
