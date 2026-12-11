<?php

namespace Sunaoka\Aws\Structures\EndUserMessaging\ListAgreementAcceptances;

trait ListAgreementAcceptancesTrait
{
    /**
     * @param ListAgreementAcceptancesRequest $args
     * @return ListAgreementAcceptancesResponse
     */
    public function listAgreementAcceptances(ListAgreementAcceptancesRequest $args)
    {
        $result = parent::listAgreementAcceptances($args->toArray());
        return new ListAgreementAcceptancesResponse($result->toArray());
    }
}
