<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\CreateOmniSlo;

trait CreateOmniSloTrait
{
    /**
     * @param CreateOmniSloRequest $args
     * @return CreateOmniSloResponse
     */
    public function createOmniSlo(CreateOmniSloRequest $args)
    {
        $result = parent::createOmniSlo($args->toArray());
        return new CreateOmniSloResponse($result->toArray());
    }
}
