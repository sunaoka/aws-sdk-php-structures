<?php

namespace Sunaoka\Aws\Structures\Continuum\ListPackageDecisions;

trait ListPackageDecisionsTrait
{
    /**
     * @param ListPackageDecisionsRequest $args
     * @return ListPackageDecisionsResponse
     */
    public function listPackageDecisions(ListPackageDecisionsRequest $args)
    {
        $result = parent::listPackageDecisions($args->toArray());
        return new ListPackageDecisionsResponse($result->toArray());
    }
}
