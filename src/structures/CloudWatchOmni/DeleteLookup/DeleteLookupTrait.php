<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\DeleteLookup;

trait DeleteLookupTrait
{
    /**
     * @param DeleteLookupRequest $args
     * @return DeleteLookupResponse
     */
    public function deleteLookup(DeleteLookupRequest $args)
    {
        $result = parent::deleteLookup($args->toArray());
        return new DeleteLookupResponse($result->toArray());
    }
}
