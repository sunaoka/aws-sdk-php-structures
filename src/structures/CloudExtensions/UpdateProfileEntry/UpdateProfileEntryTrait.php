<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\UpdateProfileEntry;

trait UpdateProfileEntryTrait
{
    /**
     * @param UpdateProfileEntryRequest $args
     * @return UpdateProfileEntryResponse
     */
    public function updateProfileEntry(UpdateProfileEntryRequest $args)
    {
        $result = parent::updateProfileEntry($args->toArray());
        return new UpdateProfileEntryResponse($result->toArray());
    }
}
