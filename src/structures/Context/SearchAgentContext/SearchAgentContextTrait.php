<?php

namespace Sunaoka\Aws\Structures\Context\SearchAgentContext;

trait SearchAgentContextTrait
{
    /**
     * @param SearchAgentContextRequest $args
     * @return SearchAgentContextResponse
     */
    public function searchAgentContext(SearchAgentContextRequest $args)
    {
        $result = parent::searchAgentContext($args->toArray());
        return new SearchAgentContextResponse($result->toArray());
    }
}
