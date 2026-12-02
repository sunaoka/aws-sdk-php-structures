<?php

namespace Sunaoka\Aws\Structures\Context\GetAgentContext;

trait GetAgentContextTrait
{
    /**
     * @param GetAgentContextRequest $args
     * @return GetAgentContextResponse
     */
    public function getAgentContext(GetAgentContextRequest $args)
    {
        $result = parent::getAgentContext($args->toArray());
        return new GetAgentContextResponse($result->toArray());
    }
}
