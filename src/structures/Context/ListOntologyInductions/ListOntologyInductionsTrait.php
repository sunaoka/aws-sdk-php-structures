<?php

namespace Sunaoka\Aws\Structures\Context\ListOntologyInductions;

trait ListOntologyInductionsTrait
{
    /**
     * @param ListOntologyInductionsRequest $args
     * @return ListOntologyInductionsResponse
     */
    public function listOntologyInductions(ListOntologyInductionsRequest $args)
    {
        $result = parent::listOntologyInductions($args->toArray());
        return new ListOntologyInductionsResponse($result->toArray());
    }
}
