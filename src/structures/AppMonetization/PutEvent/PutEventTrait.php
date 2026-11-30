<?php

namespace Sunaoka\Aws\Structures\AppMonetization\PutEvent;

trait PutEventTrait
{
    /**
     * @param PutEventRequest $args
     * @return PutEventResponse
     */
    public function putEvent(PutEventRequest $args)
    {
        $result = parent::putEvent($args->toArray());
        return new PutEventResponse($result->toArray());
    }
}
