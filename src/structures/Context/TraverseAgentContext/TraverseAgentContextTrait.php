<?php

namespace Sunaoka\Aws\Structures\Context\TraverseAgentContext;

trait TraverseAgentContextTrait
{
    /**
     * @param TraverseAgentContextRequest $args
     * @return TraverseAgentContextResponse
     */
    public function traverseAgentContext(TraverseAgentContextRequest $args)
    {
        $result = parent::traverseAgentContext($args->toArray());
        return new TraverseAgentContextResponse($result->toArray());
    }
}
