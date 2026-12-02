<?php

namespace Sunaoka\Aws\Structures\Context\GetTask;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $agentContextId
 * @property string $taskId
 */
class GetTaskRequest extends Request
{
    /**
     * @param array{
     *     agentContextId: string,
     *     taskId: string
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
