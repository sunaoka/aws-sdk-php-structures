<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\ListAgenticContexts;

trait ListAgenticContextsTrait
{
    /**
     * @param ListAgenticContextsRequest $args
     * @return ListAgenticContextsResponse
     */
    public function listAgenticContexts(ListAgenticContextsRequest $args)
    {
        $result = parent::listAgenticContexts($args->toArray());
        return new ListAgenticContextsResponse($result->toArray());
    }
}
