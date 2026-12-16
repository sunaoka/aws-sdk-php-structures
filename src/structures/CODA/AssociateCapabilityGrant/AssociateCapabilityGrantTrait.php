<?php

namespace Sunaoka\Aws\Structures\CODA\AssociateCapabilityGrant;

trait AssociateCapabilityGrantTrait
{
    /**
     * @param AssociateCapabilityGrantRequest $args
     * @return AssociateCapabilityGrantResponse
     */
    public function associateCapabilityGrant(AssociateCapabilityGrantRequest $args)
    {
        $result = parent::associateCapabilityGrant($args->toArray());
        return new AssociateCapabilityGrantResponse($result->toArray());
    }
}
