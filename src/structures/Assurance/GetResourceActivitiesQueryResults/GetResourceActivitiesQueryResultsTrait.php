<?php

namespace Sunaoka\Aws\Structures\Assurance\GetResourceActivitiesQueryResults;

trait GetResourceActivitiesQueryResultsTrait
{
    /**
     * @param GetResourceActivitiesQueryResultsRequest $args
     * @return GetResourceActivitiesQueryResultsResponse
     */
    public function getResourceActivitiesQueryResults(GetResourceActivitiesQueryResultsRequest $args)
    {
        $result = parent::getResourceActivitiesQueryResults($args->toArray());
        return new GetResourceActivitiesQueryResultsResponse($result->toArray());
    }
}
