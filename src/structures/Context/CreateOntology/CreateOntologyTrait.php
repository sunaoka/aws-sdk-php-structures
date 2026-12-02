<?php

namespace Sunaoka\Aws\Structures\Context\CreateOntology;

trait CreateOntologyTrait
{
    /**
     * @param CreateOntologyRequest $args
     * @return CreateOntologyResponse
     */
    public function createOntology(CreateOntologyRequest $args)
    {
        $result = parent::createOntology($args->toArray());
        return new CreateOntologyResponse($result->toArray());
    }
}
