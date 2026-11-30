<?php

namespace Sunaoka\Aws\Structures\AppMonetization\CreateBillingPortalSession;

trait CreateBillingPortalSessionTrait
{
    /**
     * @param CreateBillingPortalSessionRequest $args
     * @return CreateBillingPortalSessionResponse
     */
    public function createBillingPortalSession(CreateBillingPortalSessionRequest $args)
    {
        $result = parent::createBillingPortalSession($args->toArray());
        return new CreateBillingPortalSessionResponse($result->toArray());
    }
}
