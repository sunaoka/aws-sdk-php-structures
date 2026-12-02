<?php

namespace Sunaoka\Aws\Structures\Assurance\GetChatMessages;

trait GetChatMessagesTrait
{
    /**
     * @param GetChatMessagesRequest $args
     * @return GetChatMessagesResponse
     */
    public function getChatMessages(GetChatMessagesRequest $args)
    {
        $result = parent::getChatMessages($args->toArray());
        return new GetChatMessagesResponse($result->toArray());
    }
}
