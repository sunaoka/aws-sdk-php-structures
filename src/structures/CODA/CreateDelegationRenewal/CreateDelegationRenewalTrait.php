<?php

namespace Sunaoka\Aws\Structures\CODA\CreateDelegationRenewal;

trait CreateDelegationRenewalTrait
{
    /**
     * @param CreateDelegationRenewalRequest $args
     * @return CreateDelegationRenewalResponse
     */
    public function createDelegationRenewal(CreateDelegationRenewalRequest $args)
    {
        $result = parent::createDelegationRenewal($args->toArray());
        return new CreateDelegationRenewalResponse($result->toArray());
    }
}
