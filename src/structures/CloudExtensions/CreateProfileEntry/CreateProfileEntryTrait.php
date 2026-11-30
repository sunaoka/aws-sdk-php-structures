<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\CreateProfileEntry;

trait CreateProfileEntryTrait
{
    /**
     * @param CreateProfileEntryRequest $args
     * @return CreateProfileEntryResponse
     */
    public function createProfileEntry(CreateProfileEntryRequest $args)
    {
        $result = parent::createProfileEntry($args->toArray());
        return new CreateProfileEntryResponse($result->toArray());
    }
}
