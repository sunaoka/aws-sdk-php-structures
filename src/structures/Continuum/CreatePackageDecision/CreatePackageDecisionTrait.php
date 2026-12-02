<?php

namespace Sunaoka\Aws\Structures\Continuum\CreatePackageDecision;

trait CreatePackageDecisionTrait
{
    /**
     * @param CreatePackageDecisionRequest $args
     * @return CreatePackageDecisionResponse
     */
    public function createPackageDecision(CreatePackageDecisionRequest $args)
    {
        $result = parent::createPackageDecision($args->toArray());
        return new CreatePackageDecisionResponse($result->toArray());
    }
}
