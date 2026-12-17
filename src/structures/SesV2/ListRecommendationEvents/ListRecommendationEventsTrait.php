<?php

namespace Sunaoka\Aws\Structures\SesV2\ListRecommendationEvents;

trait ListRecommendationEventsTrait
{
    /**
     * @param ListRecommendationEventsRequest $args
     * @return ListRecommendationEventsResponse
     */
    public function listRecommendationEvents(ListRecommendationEventsRequest $args)
    {
        $result = parent::listRecommendationEvents($args->toArray());
        return new ListRecommendationEventsResponse($result->toArray());
    }
}
