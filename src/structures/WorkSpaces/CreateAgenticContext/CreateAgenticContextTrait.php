<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\CreateAgenticContext;

trait CreateAgenticContextTrait
{
    /**
     * @param CreateAgenticContextRequest $args
     * @return CreateAgenticContextResponse
     */
    public function createAgenticContext(CreateAgenticContextRequest $args)
    {
        $result = parent::createAgenticContext($args->toArray());
        return new CreateAgenticContextResponse($result->toArray());
    }
}
