<?php

namespace Sunaoka\Aws\Structures\EndUserMessaging\GetAgreement;

trait GetAgreementTrait
{
    /**
     * @param GetAgreementRequest $args
     * @return GetAgreementResponse
     */
    public function getAgreement(GetAgreementRequest $args)
    {
        $result = parent::getAgreement($args->toArray());
        return new GetAgreementResponse($result->toArray());
    }
}
