<?php

namespace Sunaoka\Aws\Structures\EndUserMessaging\DeleteAgreementAcceptance;

trait DeleteAgreementAcceptanceTrait
{
    /**
     * @param DeleteAgreementAcceptanceRequest $args
     * @return DeleteAgreementAcceptanceResponse
     */
    public function deleteAgreementAcceptance(DeleteAgreementAcceptanceRequest $args)
    {
        $result = parent::deleteAgreementAcceptance($args->toArray());
        return new DeleteAgreementAcceptanceResponse($result->toArray());
    }
}
