<?php

namespace Sunaoka\Aws\Structures\Context\GetOntologyInduction;

trait GetOntologyInductionTrait
{
    /**
     * @param GetOntologyInductionRequest $args
     * @return GetOntologyInductionResponse
     */
    public function getOntologyInduction(GetOntologyInductionRequest $args)
    {
        $result = parent::getOntologyInduction($args->toArray());
        return new GetOntologyInductionResponse($result->toArray());
    }
}
