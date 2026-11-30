<?php

namespace Sunaoka\Aws\Structures\CloudExtensions\DeleteProfileEntry;

trait DeleteProfileEntryTrait
{
    /**
     * @param DeleteProfileEntryRequest $args
     * @return void
     */
    public function deleteProfileEntry(DeleteProfileEntryRequest $args)
    {
        parent::deleteProfileEntry($args->toArray());
    }
}
