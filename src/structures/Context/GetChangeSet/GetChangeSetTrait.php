<?php

namespace Sunaoka\Aws\Structures\Context\GetChangeSet;

trait GetChangeSetTrait
{
    /**
     * @param GetChangeSetRequest $args
     * @return GetChangeSetResponse
     */
    public function getChangeSet(GetChangeSetRequest $args)
    {
        $result = parent::getChangeSet($args->toArray());
        return new GetChangeSetResponse($result->toArray());
    }
}
