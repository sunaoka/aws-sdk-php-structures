<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\GetLookup;

trait GetLookupTrait
{
    /**
     * @param GetLookupRequest $args
     * @return GetLookupResponse
     */
    public function getLookup(GetLookupRequest $args)
    {
        $result = parent::getLookup($args->toArray());
        return new GetLookupResponse($result->toArray());
    }
}
