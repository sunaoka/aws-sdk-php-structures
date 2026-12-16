<?php

namespace Sunaoka\Aws\Structures\CODA\RejectDelegation;

trait RejectDelegationTrait
{
    /**
     * @param RejectDelegationRequest $args
     * @return RejectDelegationResponse
     */
    public function rejectDelegation(RejectDelegationRequest $args)
    {
        $result = parent::rejectDelegation($args->toArray());
        return new RejectDelegationResponse($result->toArray());
    }
}
