<?php

namespace Sunaoka\Aws\Structures\CODA\AcceptDelegation;

trait AcceptDelegationTrait
{
    /**
     * @param AcceptDelegationRequest $args
     * @return AcceptDelegationResponse
     */
    public function acceptDelegation(AcceptDelegationRequest $args)
    {
        $result = parent::acceptDelegation($args->toArray());
        return new AcceptDelegationResponse($result->toArray());
    }
}
