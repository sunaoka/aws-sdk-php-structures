<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\GetOmniSlo;

trait GetOmniSloTrait
{
    /**
     * @param GetOmniSloRequest $args
     * @return GetOmniSloResponse
     */
    public function getOmniSlo(GetOmniSloRequest $args)
    {
        $result = parent::getOmniSlo($args->toArray());
        return new GetOmniSloResponse($result->toArray());
    }
}
