<?php

namespace Sunaoka\Aws\Structures\Context\TraverseAgentContext;

use Sunaoka\Aws\Structures\Request;

/**
 * @property int<1, 1000>|null $maxResults
 * @property string|null $nextToken
 * @property string $agentContextId
 * @property string $nodeId
 * @property Shapes\TraversalStrategy $traversalStrategy
 */
class TraverseAgentContextRequest extends Request
{
    /**
     * @param array{
     *     maxResults?: int<1, 1000>|null,
     *     nextToken?: string|null,
     *     agentContextId: string,
     *     nodeId: string,
     *     traversalStrategy: Shapes\TraversalStrategy
     * } $args
     */
    public function __construct(array $args)
    {
        $this->__data = $args;
    }
}
