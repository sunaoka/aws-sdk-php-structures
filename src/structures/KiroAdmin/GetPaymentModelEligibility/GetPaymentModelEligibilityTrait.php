<?php

namespace Sunaoka\Aws\Structures\KiroAdmin\GetPaymentModelEligibility;

trait GetPaymentModelEligibilityTrait
{
    /**
     * @param GetPaymentModelEligibilityRequest $args
     * @return GetPaymentModelEligibilityResponse
     */
    public function getPaymentModelEligibility(GetPaymentModelEligibilityRequest $args)
    {
        $result = parent::getPaymentModelEligibility($args->toArray());
        return new GetPaymentModelEligibilityResponse($result->toArray());
    }
}
