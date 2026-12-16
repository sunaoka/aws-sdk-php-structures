<?php

namespace Sunaoka\Aws\Structures\CODA\CancelDelegation;

trait CancelDelegationTrait
{
    /**
     * @param CancelDelegationRequest $args
     * @return CancelDelegationResponse
     */
    public function cancelDelegation(CancelDelegationRequest $args)
    {
        $result = parent::cancelDelegation($args->toArray());
        return new CancelDelegationResponse($result->toArray());
    }
}
