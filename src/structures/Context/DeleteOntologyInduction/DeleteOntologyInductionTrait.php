<?php

namespace Sunaoka\Aws\Structures\Context\DeleteOntologyInduction;

trait DeleteOntologyInductionTrait
{
    /**
     * @param DeleteOntologyInductionRequest $args
     * @return DeleteOntologyInductionResponse
     */
    public function deleteOntologyInduction(DeleteOntologyInductionRequest $args)
    {
        $result = parent::deleteOntologyInduction($args->toArray());
        return new DeleteOntologyInductionResponse($result->toArray());
    }
}
