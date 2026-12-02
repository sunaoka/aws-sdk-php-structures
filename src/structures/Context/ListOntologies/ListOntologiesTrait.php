<?php

namespace Sunaoka\Aws\Structures\Context\ListOntologies;

trait ListOntologiesTrait
{
    /**
     * @param ListOntologiesRequest $args
     * @return ListOntologiesResponse
     */
    public function listOntologies(ListOntologiesRequest $args)
    {
        $result = parent::listOntologies($args->toArray());
        return new ListOntologiesResponse($result->toArray());
    }
}
