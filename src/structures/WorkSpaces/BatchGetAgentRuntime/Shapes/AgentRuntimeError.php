<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetAgentRuntime\Shapes;

use Sunaoka\Aws\Structures\Shape;

/**
 * @property string $AgentRuntimeId
 * @property 'NOT_FOUND' $ErrorCode
 * @property string $Message
 */
class AgentRuntimeError extends Shape
{
    /**
     * @param array{
     *     AgentRuntimeId: string,
     *     ErrorCode: 'NOT_FOUND',
     *     Message: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
