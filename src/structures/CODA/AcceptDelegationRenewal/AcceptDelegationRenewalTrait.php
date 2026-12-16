<?php

namespace Sunaoka\Aws\Structures\CODA\AcceptDelegationRenewal;

trait AcceptDelegationRenewalTrait
{
    /**
     * @param AcceptDelegationRenewalRequest $args
     * @return AcceptDelegationRenewalResponse
     */
    public function acceptDelegationRenewal(AcceptDelegationRenewalRequest $args)
    {
        $result = parent::acceptDelegationRenewal($args->toArray());
        return new AcceptDelegationRenewalResponse($result->toArray());
    }
}
