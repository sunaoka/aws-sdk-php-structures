<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\UpdateAliasRouting;

trait UpdateAliasRoutingTrait
{
    /**
     * @param UpdateAliasRoutingRequest $args
     * @return UpdateAliasRoutingResponse
     */
    public function updateAliasRouting(UpdateAliasRoutingRequest $args)
    {
        $result = parent::updateAliasRouting($args->toArray());
        return new UpdateAliasRoutingResponse($result->toArray());
    }
}
