<?php

namespace Sunaoka\Aws\Structures\Assurance\StartResourceActivitiesQuery;

trait StartResourceActivitiesQueryTrait
{
    /**
     * @param StartResourceActivitiesQueryRequest $args
     * @return StartResourceActivitiesQueryResponse
     */
    public function startResourceActivitiesQuery(StartResourceActivitiesQueryRequest $args)
    {
        $result = parent::startResourceActivitiesQuery($args->toArray());
        return new StartResourceActivitiesQueryResponse($result->toArray());
    }
}
