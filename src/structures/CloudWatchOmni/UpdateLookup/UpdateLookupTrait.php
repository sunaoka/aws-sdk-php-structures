<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\UpdateLookup;

trait UpdateLookupTrait
{
    /**
     * @param UpdateLookupRequest $args
     * @return UpdateLookupResponse
     */
    public function updateLookup(UpdateLookupRequest $args)
    {
        $result = parent::updateLookup($args->toArray());
        return new UpdateLookupResponse($result->toArray());
    }
}
