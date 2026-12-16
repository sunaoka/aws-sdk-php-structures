<?php

namespace Sunaoka\Aws\Structures\CODA\RevokeDelegation;

trait RevokeDelegationTrait
{
    /**
     * @param RevokeDelegationRequest $args
     * @return RevokeDelegationResponse
     */
    public function revokeDelegation(RevokeDelegationRequest $args)
    {
        $result = parent::revokeDelegation($args->toArray());
        return new RevokeDelegationResponse($result->toArray());
    }
}
