<?php

namespace Sunaoka\Aws\Structures\Context\DeleteOntology;

trait DeleteOntologyTrait
{
    /**
     * @param DeleteOntologyRequest $args
     * @return DeleteOntologyResponse
     */
    public function deleteOntology(DeleteOntologyRequest $args)
    {
        $result = parent::deleteOntology($args->toArray());
        return new DeleteOntologyResponse($result->toArray());
    }
}
