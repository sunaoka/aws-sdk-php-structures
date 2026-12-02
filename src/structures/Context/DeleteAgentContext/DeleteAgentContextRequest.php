<?php

namespace Sunaoka\Aws\Structures\Context\DeleteAgentContext;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $agentContextId
 */
class DeleteAgentContextRequest extends Request
{
    /**
     * @param array{agentContextId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
