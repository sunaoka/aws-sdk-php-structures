<?php

namespace Sunaoka\Aws\Structures\CODA\ListDelegations;

trait ListDelegationsTrait
{
    /**
     * @param ListDelegationsRequest $args
     * @return ListDelegationsResponse
     */
    public function listDelegations(ListDelegationsRequest $args)
    {
        $result = parent::listDelegations($args->toArray());
        return new ListDelegationsResponse($result->toArray());
    }
}
