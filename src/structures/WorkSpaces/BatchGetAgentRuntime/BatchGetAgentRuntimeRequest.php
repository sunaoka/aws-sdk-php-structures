<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\BatchGetAgentRuntime;

use Sunaoka\Aws\Structures\Request;

/**
 * @property list<string> $AgentRuntimeIds
 */
class BatchGetAgentRuntimeRequest extends Request
{
    /**
     * @param array{AgentRuntimeIds: list<string>} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
