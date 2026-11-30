<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\UpdateOmniSlo;

trait UpdateOmniSloTrait
{
    /**
     * @param UpdateOmniSloRequest $args
     * @return UpdateOmniSloResponse
     */
    public function updateOmniSlo(UpdateOmniSloRequest $args)
    {
        $result = parent::updateOmniSlo($args->toArray());
        return new UpdateOmniSloResponse($result->toArray());
    }
}
