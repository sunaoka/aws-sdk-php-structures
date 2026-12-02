<?php

namespace Sunaoka\Aws\Structures\Assurance\Chat;

trait ChatTrait
{
    /**
     * @param ChatRequest $args
     * @return ChatResponse
     */
    public function chat(ChatRequest $args)
    {
        $result = parent::chat($args->toArray());
        return new ChatResponse($result->toArray());
    }
}
