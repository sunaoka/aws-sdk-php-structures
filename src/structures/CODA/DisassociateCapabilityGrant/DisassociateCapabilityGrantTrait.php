<?php

namespace Sunaoka\Aws\Structures\CODA\DisassociateCapabilityGrant;

trait DisassociateCapabilityGrantTrait
{
    /**
     * @param DisassociateCapabilityGrantRequest $args
     * @return DisassociateCapabilityGrantResponse
     */
    public function disassociateCapabilityGrant(DisassociateCapabilityGrantRequest $args)
    {
        $result = parent::disassociateCapabilityGrant($args->toArray());
        return new DisassociateCapabilityGrantResponse($result->toArray());
    }
}
