<?php

namespace Sunaoka\Aws\Structures\Resiliencehubv2\ListServiceScoreEvents;

trait ListServiceScoreEventsTrait
{
    /**
     * @param ListServiceScoreEventsRequest $args
     * @return ListServiceScoreEventsResponse
     */
    public function listServiceScoreEvents(ListServiceScoreEventsRequest $args)
    {
        $result = parent::listServiceScoreEvents($args->toArray());
        return new ListServiceScoreEventsResponse($result->toArray());
    }
}
