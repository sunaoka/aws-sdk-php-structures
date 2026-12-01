<?php

namespace Sunaoka\Aws\Structures\AmplifyGen3\ListEnvironments;

trait ListEnvironmentsTrait
{
    /**
     * @param ListEnvironmentsRequest $args
     * @return ListEnvironmentsResponse
     */
    public function listEnvironments(ListEnvironmentsRequest $args)
    {
        $result = parent::listEnvironments($args->toArray());
        return new ListEnvironmentsResponse($result->toArray());
    }
}
