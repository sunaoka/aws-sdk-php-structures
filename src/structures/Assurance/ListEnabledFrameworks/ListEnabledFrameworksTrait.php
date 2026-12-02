<?php

namespace Sunaoka\Aws\Structures\Assurance\ListEnabledFrameworks;

trait ListEnabledFrameworksTrait
{
    /**
     * @param ListEnabledFrameworksRequest $args
     * @return ListEnabledFrameworksResponse
     */
    public function listEnabledFrameworks(ListEnabledFrameworksRequest $args)
    {
        $result = parent::listEnabledFrameworks($args->toArray());
        return new ListEnabledFrameworksResponse($result->toArray());
    }
}
