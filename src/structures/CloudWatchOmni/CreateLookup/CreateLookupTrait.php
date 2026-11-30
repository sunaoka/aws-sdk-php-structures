<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateLookup;

trait CreateLookupTrait
{
    /**
     * @param CreateLookupRequest $args
     * @return CreateLookupResponse
     */
    public function createLookup(CreateLookupRequest $args)
    {
        $result = parent::createLookup($args->toArray());
        return new CreateLookupResponse($result->toArray());
    }
}
