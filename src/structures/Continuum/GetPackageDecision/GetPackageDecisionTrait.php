<?php

namespace Sunaoka\Aws\Structures\Continuum\GetPackageDecision;

trait GetPackageDecisionTrait
{
    /**
     * @param GetPackageDecisionRequest $args
     * @return GetPackageDecisionResponse
     */
    public function getPackageDecision(GetPackageDecisionRequest $args)
    {
        $result = parent::getPackageDecision($args->toArray());
        return new GetPackageDecisionResponse($result->toArray());
    }
}
