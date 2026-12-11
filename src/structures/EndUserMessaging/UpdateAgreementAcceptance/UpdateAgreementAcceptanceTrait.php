<?php

namespace Sunaoka\Aws\Structures\EndUserMessaging\UpdateAgreementAcceptance;

trait UpdateAgreementAcceptanceTrait
{
    /**
     * @param UpdateAgreementAcceptanceRequest $args
     * @return UpdateAgreementAcceptanceResponse
     */
    public function updateAgreementAcceptance(UpdateAgreementAcceptanceRequest $args)
    {
        $result = parent::updateAgreementAcceptance($args->toArray());
        return new UpdateAgreementAcceptanceResponse($result->toArray());
    }
}
