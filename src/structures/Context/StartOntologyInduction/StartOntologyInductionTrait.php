<?php

namespace Sunaoka\Aws\Structures\Context\StartOntologyInduction;

trait StartOntologyInductionTrait
{
    /**
     * @param StartOntologyInductionRequest $args
     * @return StartOntologyInductionResponse
     */
    public function startOntologyInduction(StartOntologyInductionRequest $args)
    {
        $result = parent::startOntologyInduction($args->toArray());
        return new StartOntologyInductionResponse($result->toArray());
    }
}
