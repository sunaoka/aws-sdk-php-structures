<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\DeleteOmniSlo;

trait DeleteOmniSloTrait
{
    /**
     * @param DeleteOmniSloRequest $args
     * @return DeleteOmniSloResponse
     */
    public function deleteOmniSlo(DeleteOmniSloRequest $args)
    {
        $result = parent::deleteOmniSlo($args->toArray());
        return new DeleteOmniSloResponse($result->toArray());
    }
}
