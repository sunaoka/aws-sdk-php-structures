<?php

namespace Sunaoka\Aws\Structures\Context\UpdateChangeSet;

trait UpdateChangeSetTrait
{
    /**
     * @param UpdateChangeSetRequest $args
     * @return UpdateChangeSetResponse
     */
    public function updateChangeSet(UpdateChangeSetRequest $args)
    {
        $result = parent::updateChangeSet($args->toArray());
        return new UpdateChangeSetResponse($result->toArray());
    }
}
