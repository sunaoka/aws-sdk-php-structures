<?php

namespace Sunaoka\Aws\Structures\Context\CancelOntologyInduction;

trait CancelOntologyInductionTrait
{
    /**
     * @param CancelOntologyInductionRequest $args
     * @return CancelOntologyInductionResponse
     */
    public function cancelOntologyInduction(CancelOntologyInductionRequest $args)
    {
        $result = parent::cancelOntologyInduction($args->toArray());
        return new CancelOntologyInductionResponse($result->toArray());
    }
}
