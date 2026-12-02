<?php

namespace Sunaoka\Aws\Structures\Context\ListChangeSetOperations;

trait ListChangeSetOperationsTrait
{
    /**
     * @param ListChangeSetOperationsRequest $args
     * @return ListChangeSetOperationsResponse
     */
    public function listChangeSetOperations(ListChangeSetOperationsRequest $args)
    {
        $result = parent::listChangeSetOperations($args->toArray());
        return new ListChangeSetOperationsResponse($result->toArray());
    }
}
