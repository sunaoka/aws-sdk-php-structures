<?php

namespace Sunaoka\Aws\Structures\Assurance\ListChatSessions;

trait ListChatSessionsTrait
{
    /**
     * @param ListChatSessionsRequest $args
     * @return ListChatSessionsResponse
     */
    public function listChatSessions(ListChatSessionsRequest $args)
    {
        $result = parent::listChatSessions($args->toArray());
        return new ListChatSessionsResponse($result->toArray());
    }
}
