<?php

namespace Sunaoka\Aws\Structures\AppMonetization\PutAwsServiceEvent;

trait PutAwsServiceEventTrait
{
    /**
     * @param PutAwsServiceEventRequest $args
     * @return PutAwsServiceEventResponse
     */
    public function putAwsServiceEvent(PutAwsServiceEventRequest $args)
    {
        $result = parent::putAwsServiceEvent($args->toArray());
        return new PutAwsServiceEventResponse($result->toArray());
    }
}
