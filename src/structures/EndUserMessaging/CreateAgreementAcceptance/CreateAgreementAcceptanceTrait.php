<?php

namespace Sunaoka\Aws\Structures\EndUserMessaging\CreateAgreementAcceptance;

trait CreateAgreementAcceptanceTrait
{
    /**
     * @param CreateAgreementAcceptanceRequest $args
     * @return CreateAgreementAcceptanceResponse
     */
    public function createAgreementAcceptance(CreateAgreementAcceptanceRequest $args)
    {
        $result = parent::createAgreementAcceptance($args->toArray());
        return new CreateAgreementAcceptanceResponse($result->toArray());
    }
}
