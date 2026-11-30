<?php

namespace Sunaoka\Aws\Structures\WorkSpaces\DeleteAgenticContext;

trait DeleteAgenticContextTrait
{
    /**
     * @param DeleteAgenticContextRequest $args
     * @return DeleteAgenticContextResponse
     */
    public function deleteAgenticContext(DeleteAgenticContextRequest $args)
    {
        $result = parent::deleteAgenticContext($args->toArray());
        return new DeleteAgenticContextResponse($result->toArray());
    }
}
