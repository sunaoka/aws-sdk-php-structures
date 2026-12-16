<?php

namespace Sunaoka\Aws\Structures\CODA\GetCapabilityGrant;

trait GetCapabilityGrantTrait
{
    /**
     * @param GetCapabilityGrantRequest $args
     * @return GetCapabilityGrantResponse
     */
    public function getCapabilityGrant(GetCapabilityGrantRequest $args)
    {
        $result = parent::getCapabilityGrant($args->toArray());
        return new GetCapabilityGrantResponse($result->toArray());
    }
}
