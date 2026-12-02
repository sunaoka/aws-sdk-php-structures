<?php

namespace Sunaoka\Aws\Structures\Context\GetOntology;

trait GetOntologyTrait
{
    /**
     * @param GetOntologyRequest $args
     * @return GetOntologyResponse
     */
    public function getOntology(GetOntologyRequest $args)
    {
        $result = parent::getOntology($args->toArray());
        return new GetOntologyResponse($result->toArray());
    }
}
