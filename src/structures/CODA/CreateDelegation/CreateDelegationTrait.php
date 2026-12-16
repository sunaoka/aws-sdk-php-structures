<?php

namespace Sunaoka\Aws\Structures\CODA\CreateDelegation;

trait CreateDelegationTrait
{
    /**
     * @param CreateDelegationRequest $args
     * @return CreateDelegationResponse
     */
    public function createDelegation(CreateDelegationRequest $args)
    {
        $result = parent::createDelegation($args->toArray());
        return new CreateDelegationResponse($result->toArray());
    }
}
