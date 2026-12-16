<?php

namespace Sunaoka\Aws\Structures\CODA\RejectDelegationRenewal;

trait RejectDelegationRenewalTrait
{
    /**
     * @param RejectDelegationRenewalRequest $args
     * @return RejectDelegationRenewalResponse
     */
    public function rejectDelegationRenewal(RejectDelegationRenewalRequest $args)
    {
        $result = parent::rejectDelegationRenewal($args->toArray());
        return new RejectDelegationRenewalResponse($result->toArray());
    }
}
