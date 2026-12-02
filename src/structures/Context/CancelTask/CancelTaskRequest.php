<?php

namespace Sunaoka\Aws\Structures\Context\CancelTask;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $agentContextId
 * @property string $taskId
 */
class CancelTaskRequest extends Request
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
