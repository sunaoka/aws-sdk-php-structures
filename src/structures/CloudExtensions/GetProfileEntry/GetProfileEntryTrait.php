<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\GetProfileEntry;

trait GetProfileEntryTrait
{
    /**
     * @param GetProfileEntryRequest $args
     * @return GetProfileEntryResponse
     */
    public function getProfileEntry(GetProfileEntryRequest $args)
    {
        $result = parent::getProfileEntry($args->toArray());
        return new GetProfileEntryResponse($result->toArray());
    }
}
