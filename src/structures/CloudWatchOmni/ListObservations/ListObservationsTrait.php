<?php

namespace Sunaoka\Aws\Structures\CloudWatchOmni\ListObservations;

trait ListObservationsTrait
{
    /**
     * @param ListObservationsRequest $args
     * @return ListObservationsResponse
     */
    public function listObservations(ListObservationsRequest $args)
    {
        $result = parent::listObservations($args->toArray());
        return new ListObservationsResponse($result->toArray());
    }
}
