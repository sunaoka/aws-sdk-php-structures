<?php

namespace Sunaoka\Aws\Structures\CODA\GetDelegation;

trait GetDelegationTrait
{
    /**
     * @param GetDelegationRequest $args
     * @return GetDelegationResponse
     */
    public function getDelegation(GetDelegationRequest $args)
    {
        $result = parent::getDelegation($args->toArray());
        return new GetDelegationResponse($result->toArray());
    }
}
