<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\GetAgenticContext;

trait GetAgenticContextTrait
{
    /**
     * @param GetAgenticContextRequest $args
     * @return GetAgenticContextResponse
     */
    public function getAgenticContext(GetAgenticContextRequest $args)
    {
        $result = parent::getAgenticContext($args->toArray());
        return new GetAgenticContextResponse($result->toArray());
    }
}
