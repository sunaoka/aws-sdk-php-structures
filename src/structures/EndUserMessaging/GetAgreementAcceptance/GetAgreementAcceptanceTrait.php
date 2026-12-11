<?php

namespace Sunaoka\Aws\Structures\EndUserMessaging\GetAgreementAcceptance;

trait GetAgreementAcceptanceTrait
{
    /**
     * @param GetAgreementAcceptanceRequest $args
     * @return GetAgreementAcceptanceResponse
     */
    public function getAgreementAcceptance(GetAgreementAcceptanceRequest $args)
    {
        $result = parent::getAgreementAcceptance($args->toArray());
        return new GetAgreementAcceptanceResponse($result->toArray());
    }
}
