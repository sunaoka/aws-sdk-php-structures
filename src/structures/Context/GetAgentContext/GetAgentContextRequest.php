<?php

namespace Sunaoka\Aws\Structures\Context\GetAgentContext;

use Sunaoka\Aws\Structures\Request;

/**
 * @property string $agentContextId
 */
class GetAgentContextRequest extends Request
{
    /**
     * @param array{agentContextId: string} $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
