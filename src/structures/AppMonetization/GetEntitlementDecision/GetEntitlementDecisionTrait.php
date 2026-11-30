<?php

namespace Sunaoka\Aws\Structures\AppMonetization\GetEntitlementDecision;

trait GetEntitlementDecisionTrait
{
    /**
     * @param GetEntitlementDecisionRequest $args
     * @return GetEntitlementDecisionResponse
     */
    public function getEntitlementDecision(GetEntitlementDecisionRequest $args)
    {
        $result = parent::getEntitlementDecision($args->toArray());
        return new GetEntitlementDecisionResponse($result->toArray());
    }
}
